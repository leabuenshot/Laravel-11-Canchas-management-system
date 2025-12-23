<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Admin\CategoriaController;
use App\Http\Controllers\Admin\CanchaController;
use App\Http\Controllers\Admin\EquipoController;
use App\Http\Controllers\Admin\PartidoController;
use App\Http\Controllers\FixtureController;
use App\Http\Controllers\ResultadoController;
use App\Http\Controllers\TablaPosicionesController;
use App\Http\Controllers\CancelacionesController;
use App\Http\Controllers\Admin\AlertaClimaController;
use App\Http\Controllers\SolicitudEquipoController;
use App\Http\Controllers\Admin\SolicitudEquipoController as AdminSolicitudEquipoController;
use App\Http\Controllers\ReclamoController;
use App\Http\Controllers\Admin\ReclamoController as AdminReclamoController;
use App\Http\Controllers\DTController;
use App\Http\Controllers\Admin\AuditLogController;
use App\Http\Controllers\Admin\TorneoController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// Ruta pública
Route::get('/', [HomeController::class, 'index'])->name('home');

// Rutas de autenticación (si Breeze no está instalado, usar estas básicas)
Route::get('/login', function () {
    return view('auth.login');
})->middleware('guest')->name('login');

Route::post('/login', function (\Illuminate\Http\Request $request) {
    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ]);

    if (Auth::attempt($credentials, $request->boolean('remember'))) {
        $request->session()->regenerate();
        
        // Redirigir según rol
        $user = Auth::user();
        if ($user->isAdmin()) {
            return redirect()->intended(route('admin.dashboard'));
        } elseif ($user->isDT()) {
            return redirect()->intended(route('dt.dashboard'));
        }
        
        return redirect()->intended(route('home'));
    }

    return back()->withErrors([
        'email' => 'Las credenciales proporcionadas no coinciden con nuestros registros.',
    ])->onlyInput('email');
})->middleware('guest');

Route::post('/logout', function (\Illuminate\Http\Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect(route('home'));
})->middleware('auth')->name('logout');

Route::get('/register', function () {
    return view('auth.register');
})->middleware('guest')->name('register');

Route::post('/register', function (\Illuminate\Http\Request $request) {
    $validated = $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
        'password' => ['required', 'string', 'min:8', 'confirmed'],
    ]);

    $user = \App\Models\User::create([
        'name' => $validated['name'],
        'email' => $validated['email'],
        'password' => \Illuminate\Support\Facades\Hash::make($validated['password']),
        'role' => 'DT', // Por defecto DT
    ]);

    Auth::login($user);
    return redirect(route('home'));
})->middleware('guest');

// Rutas públicas
Route::get('/fixture/{categoria}', [FixtureController::class, 'index'])->name('fixture.index');
Route::get('/resultados/{categoria}', [ResultadoController::class, 'index'])->name('resultados.index');
Route::get('/tabla/{categoria}', [TablaPosicionesController::class, 'index'])->name('tabla-posiciones.index');
Route::get('/cancelaciones', [CancelacionesController::class, 'index'])->name('cancelaciones.index');
Route::get('/sumar-equipo', [SolicitudEquipoController::class, 'create'])->name('solicitud-equipo.create');
Route::post('/sumar-equipo', [SolicitudEquipoController::class, 'store'])->name('solicitud-equipo.store');

// Rutas DT (protegidas)
Route::prefix('dt')->name('dt.')->middleware(['auth', 'dt'])->group(function () {
    Route::get('/', [DTController::class, 'dashboard'])->name('dashboard');
    Route::get('/mi-equipo', [DTController::class, 'miEquipo'])->name('mi-equipo');
});

// Rutas de reclamos (requieren autenticación DT)
Route::middleware('auth')->group(function () {
    Route::get('/reclamos/mis-reclamos', [ReclamoController::class, 'misReclamos'])->name('reclamos.mis-reclamos');
    Route::get('/reclamos/partido/{partido}/create', [ReclamoController::class, 'create'])->name('reclamos.create');
    Route::post('/reclamos', [ReclamoController::class, 'store'])->name('reclamos.store');
    Route::get('/reclamos/{reclamo}', [ReclamoController::class, 'show'])->name('reclamos.show');
    Route::get('/reclamos/{reclamo}/crear-descargo', [ReclamoController::class, 'crearDescargo'])->name('reclamos.crear-descargo');
    Route::post('/reclamos/{reclamo}/descargo', [ReclamoController::class, 'storeDescargo'])->name('reclamos.store-descargo');
});

// Rutas de administración (protegidas)
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    
    // Torneos
    Route::get('torneos', [TorneoController::class, 'index'])->name('torneos.index');
    
    // CRUD Categorías
    Route::resource('categorias', CategoriaController::class);
    
    // CRUD Canchas
    Route::resource('canchas', CanchaController::class);
    
    // CRUD Equipos
    Route::resource('equipos', EquipoController::class);
    
    // CRUD Partidos
    Route::resource('partidos', PartidoController::class);
    Route::post('partidos/{partido}/cargar-resultado', [PartidoController::class, 'cargarResultado'])->name('partidos.cargar-resultado');
    
    // CRUD Alertas de Clima
    Route::resource('alerta-clima', AlertaClimaController::class);
    // Alias para sidebar
    Route::get('alertas', [AlertaClimaController::class, 'index'])->name('alertas.index');
    
    // Acción cancelar por clima
    Route::get('canchas/{cancha}/cancelar', [CanchaController::class, 'cancelarPorClima'])->name('canchas.cancelar-clima');
    
    // Solicitudes de Equipos
    Route::get('solicitudes-equipos', [AdminSolicitudEquipoController::class, 'index'])->name('solicitud-equipo.index');
    // Alias para sidebar
    Route::get('solicitudes', [AdminSolicitudEquipoController::class, 'index'])->name('solicitudes.index');
    Route::get('solicitudes-equipos/{solicitudEquipo}', [AdminSolicitudEquipoController::class, 'show'])->name('solicitud-equipo.show');
    Route::post('solicitudes-equipos/{solicitudEquipo}/aprobar', [AdminSolicitudEquipoController::class, 'aprobar'])->name('solicitud-equipo.aprobar');
    Route::post('solicitudes-equipos/{solicitudEquipo}/lista-espera', [AdminSolicitudEquipoController::class, 'listaEspera'])->name('solicitud-equipo.lista-espera');
    Route::post('solicitudes-equipos/{solicitudEquipo}/rechazar', [AdminSolicitudEquipoController::class, 'rechazar'])->name('solicitud-equipo.rechazar');
    
    // Reclamos
    Route::get('reclamos', [AdminReclamoController::class, 'index'])->name('reclamos.index');
    Route::get('reclamos/{reclamo}', [AdminReclamoController::class, 'show'])->name('reclamos.show');
    Route::post('reclamos/{reclamo}/cambiar-estado', [AdminReclamoController::class, 'cambiarEstado'])->name('reclamos.cambiar-estado');
    Route::post('reclamos/{reclamo}/solicitar-descargo', [AdminReclamoController::class, 'solicitarDescargo'])->name('reclamos.solicitar-descargo');
    
    // Audit Log
    Route::get('audit-logs', [AuditLogController::class, 'index'])->name('audit-logs.index');
    // Alias para sidebar
    Route::get('audit', [AuditLogController::class, 'index'])->name('audit.index');
});
