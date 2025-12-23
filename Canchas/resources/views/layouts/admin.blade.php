<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Administración') - {{ config('app.name', 'Laravel') }}</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <style>
        body {
            overflow-x: hidden;
            padding-top: 56px;
        }
        
        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1030;
        }
        
        #sidebar {
            min-width: 250px;
            max-width: 250px;
            min-height: calc(100vh - 56px);
            background: #343a40;
            color: #fff;
            transition: all 0.3s;
            position: fixed;
            top: 56px;
            left: 0;
            z-index: 1020;
            overflow-y: auto;
        }
        
        #sidebar.active {
            margin-left: -250px;
        }
        
        #sidebar .sidebar-header {
            padding: 20px;
            background: #2c3136;
            border-bottom: 1px solid #495057;
        }
        
        #sidebar .sidebar-header h5 {
            color: #fff;
            font-size: 1.1rem;
        }
        
        #sidebar ul.components {
            padding: 20px 0;
            list-style: none;
        }
        
        #sidebar ul li {
            margin: 0;
        }
        
        #sidebar ul li a {
            padding: 12px 20px;
            font-size: 1em;
            display: block;
            color: #adb5bd;
            text-decoration: none;
            transition: all 0.3s;
            border-left: 3px solid transparent;
        }
        
        #sidebar ul li a:hover {
            color: #fff;
            background: #495057;
            border-left-color: #0d6efd;
        }
        
        #sidebar ul li a.active {
            color: #fff;
            background: #495057;
            border-left-color: #0d6efd;
        }
        
        #sidebar ul li a i {
            margin-right: 10px;
            width: 20px;
            text-align: center;
        }
        
        #content {
            width: 100%;
            padding: 20px;
            min-height: calc(100vh - 56px);
            transition: all 0.3s;
            margin-left: 250px;
        }
        
        #content.active {
            margin-left: 0;
        }
        
        @media (max-width: 768px) {
            #sidebar {
                margin-left: -250px;
            }
            
            #sidebar.active {
                margin-left: 0;
                box-shadow: 2px 0 5px rgba(0,0,0,0.2);
            }
            
            #content {
                margin-left: 0;
            }
            
            #content.active {
                margin-left: 0;
            }
        }
    </style>
    
    @stack('styles')
</head>
<body>
    @include('partials.admin.topbar')
    
    <div class="wrapper d-flex align-items-stretch">
        @include('partials.admin.sidebar')
        
        <div id="content" class="p-4">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const sidebarToggle = document.getElementById('sidebarToggle');
            const sidebar = document.getElementById('sidebar');
            const content = document.getElementById('content');
            
            if (sidebarToggle) {
                sidebarToggle.addEventListener('click', function() {
                    sidebar.classList.toggle('active');
                    content.classList.toggle('active');
                });
            }
            
            // Cerrar sidebar al hacer click fuera en mobile
            if (window.innerWidth <= 768) {
                content.addEventListener('click', function() {
                    if (sidebar.classList.contains('active')) {
                        sidebar.classList.remove('active');
                        content.classList.remove('active');
                    }
                });
            }
        });
    </script>
    
    @stack('scripts')
</body>
</html>
