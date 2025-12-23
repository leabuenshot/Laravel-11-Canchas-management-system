<nav id="sidebar" class="sidebar">
    <div class="sidebar-header">
        <h5 class="mb-0">Menú</h5>
    </div>
    <ul class="list-unstyled components">
        <li>
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i> <span>Dashboard</span>
            </a>
        </li>
        <li>
            <a href="{{ route('admin.torneos.index') }}" class="{{ request()->routeIs('admin.torneos.*') ? 'active' : '' }}">
                <i class="bi bi-trophy"></i> <span>Torneos</span>
            </a>
        </li>
        <li>
            <a href="{{ route('admin.categorias.index') }}" class="{{ request()->routeIs('admin.categorias.*') ? 'active' : '' }}">
                <i class="bi bi-tags"></i> <span>Categorías</span>
            </a>
        </li>
        <li>
            <a href="{{ route('admin.canchas.index') }}" class="{{ request()->routeIs('admin.canchas.*') ? 'active' : '' }}">
                <i class="bi bi-geo-alt"></i> <span>Canchas</span>
            </a>
        </li>
        <li>
            <a href="{{ route('admin.equipos.index') }}" class="{{ request()->routeIs('admin.equipos.*') ? 'active' : '' }}">
                <i class="bi bi-people"></i> <span>Equipos</span>
            </a>
        </li>
        <li>
            <a href="{{ route('admin.partidos.index') }}" class="{{ request()->routeIs('admin.partidos.*') ? 'active' : '' }}">
                <i class="bi bi-calendar-event"></i> <span>Partidos</span>
            </a>
        </li>
        <li>
            <a href="{{ route('admin.solicitud-equipo.index') }}" class="{{ request()->routeIs('admin.solicitud-equipo.*') ? 'active' : '' }}">
                <i class="bi bi-person-plus"></i> <span>Solicitudes</span>
            </a>
        </li>
        <li>
            <a href="{{ route('admin.reclamos.index') }}" class="{{ request()->routeIs('admin.reclamos.*') ? 'active' : '' }}">
                <i class="bi bi-exclamation-triangle"></i> <span>Reclamos</span>
            </a>
        </li>
        <li>
            <a href="{{ route('admin.alerta-clima.index') }}" class="{{ request()->routeIs('admin.alerta-clima.*') ? 'active' : '' }}">
                <i class="bi bi-cloud-rain"></i> <span>Alertas Clima</span>
            </a>
        </li>
        <li>
            <a href="{{ route('admin.audit-logs.index') }}" class="{{ request()->routeIs('admin.audit-logs.*') ? 'active' : '' }}">
                <i class="bi bi-journal-text"></i> <span>Audit Log</span>
            </a>
        </li>
    </ul>
</nav>

