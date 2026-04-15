{{-- resources/views/layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>PIUTTEC - {{ $title ?? 'Sistema de Gestión Académica' }}</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- DataTables -->
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <!-- SweetAlert2 -->
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary: #4f46e5;
            --primary-dark: #4338ca;
            --primary-light: #818cf8;
            --secondary: #0f172a;
            --success: #10b981;
            --danger: #ef4444;
            --warning: #f59e0b;
            --info: #3b82f6;
            --dark: #1e293b;
            --light: #f8fafc;
            --gray-50: #f9fafb;
            --gray-100: #f3f4f6;
            --gray-200: #e5e7eb;
            --gray-300: #d1d5db;
            --gray-400: #9ca3af;
            --gray-500: #6b7280;
            --gray-600: #4b5563;
            --gray-700: #374151;
            --gray-800: #1f2937;
            --gray-900: #111827;
            
            --sidebar-width: 280px;
            --sidebar-collapsed-width: 80px;
            --header-height: 70px;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background: var(--gray-50);
            color: var(--gray-800);
            overflow-x: hidden;
        }
        
        /* ========== NAVBAR MODERNA ========== */
        .navbar-custom {
            background: white;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05), 0 1px 2px rgba(0, 0, 0, 0.1);
            padding: 0;
            height: var(--header-height);
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1030;
        }
        
        .navbar-custom .navbar-brand {
            font-weight: 800;
            font-size: 1.5rem;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            letter-spacing: -0.5px;
        }
        
        /* ========== SIDEBAR MODERNA ========== */
        .sidebar {
            position: fixed;
            top: var(--header-height);
            left: 0;
            width: var(--sidebar-width);
            height: calc(100vh - var(--header-height));
            background: white;
            border-right: 1px solid var(--gray-200);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            z-index: 1020;
            overflow-y: auto;
            overflow-x: hidden;
        }
        
        .sidebar.collapsed {
            width: var(--sidebar-collapsed-width);
        }
        
        .sidebar.collapsed .sidebar-menu .nav-link span,
        .sidebar.collapsed .sidebar-menu .nav-link .menu-text,
        .sidebar.collapsed .user-info,
        .sidebar.collapsed .user-role {
            display: none;
        }
        
        .sidebar.collapsed .sidebar-menu .nav-link i {
            margin: 0;
            font-size: 1.25rem;
        }
        
        .sidebar.collapsed .sidebar-menu .nav-link {
            text-align: center;
            padding: 0.75rem;
            justify-content: center;
        }
        
        .sidebar.collapsed .logo-small {
            display: block;
        }
        
        .sidebar.collapsed .logo-full {
            display: none;
        }
        
        /* Perfil de usuario en sidebar */
        .sidebar-profile {
            padding: 1.5rem;
            text-align: center;
            border-bottom: 1px solid var(--gray-200);
        }
        
        .profile-avatar {
            width: 80px;
            height: 80px;
            margin: 0 auto 1rem;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }
        
        .profile-avatar i {
            font-size: 2.5rem;
            color: white;
        }
        
        .profile-avatar .online-status {
            position: absolute;
            bottom: 5px;
            right: 5px;
            width: 14px;
            height: 14px;
            background: var(--success);
            border: 2px solid white;
            border-radius: 50%;
        }
        
        .profile-name {
            font-weight: 700;
            font-size: 1rem;
            margin-bottom: 0.25rem;
            color: var(--gray-800);
        }
        
        .profile-role {
            font-size: 0.75rem;
            padding: 0.25rem 0.75rem;
            border-radius: 50px;
            display: inline-block;
        }
        
        /* Menú de sidebar */
        .sidebar-menu {
            padding: 1rem 0;
        }
        
        .sidebar-menu .nav-item {
            margin: 0.25rem 0;
        }
        
        .sidebar-menu .nav-link {
            display: flex;
            align-items: center;
            padding: 0.75rem 1.5rem;
            color: var(--gray-600);
            transition: all 0.3s;
            border-radius: 0;
            margin: 0;
            position: relative;
        }
        
        .sidebar-menu .nav-link i {
            width: 24px;
            margin-right: 12px;
            font-size: 1.1rem;
        }
        
        .sidebar-menu .nav-link span {
            font-size: 0.875rem;
            font-weight: 500;
        }
        
        .sidebar-menu .nav-link:hover {
            background: linear-gradient(90deg, var(--gray-100) 0%, transparent 100%);
            color: var(--primary);
        }
        
        .sidebar-menu .nav-link.active {
            background: linear-gradient(90deg, rgba(79, 70, 229, 0.1) 0%, transparent 100%);
            color: var(--primary);
            border-right: 3px solid var(--primary);
        }
        
        .sidebar-menu .nav-link.active i {
            color: var(--primary);
        }
        
        /* Submenú */
        .sidebar-menu .nav-link.has-submenu {
            position: relative;
        }
        
        .sidebar-menu .nav-link.has-submenu::after {
            content: '\f054';
            font-family: 'Font Awesome 6 Free';
            font-weight: 900;
            position: absolute;
            right: 1.5rem;
            font-size: 0.7rem;
            transition: transform 0.3s;
        }
        
        .sidebar-menu .nav-link.has-submenu.open::after {
            transform: rotate(90deg);
        }
        
        .submenu {
            list-style: none;
            padding-left: 3rem;
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease;
        }
        
        .submenu.open {
            max-height: 300px;
        }
        
        .submenu .nav-link {
            padding: 0.5rem 1rem;
            font-size: 0.8rem;
        }
        
        /* ========== MAIN CONTENT ========== */
        .main-content {
            margin-top: var(--header-height);
            margin-left: var(--sidebar-width);
            padding: 1.5rem;
            transition: margin-left 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            min-height: calc(100vh - var(--header-height));
        }
        
        .main-content.sidebar-collapsed {
            margin-left: var(--sidebar-collapsed-width);
        }
        
        /* ========== TARJETAS MODERNAS ========== */
        .card-modern {
            background: white;
            border: none;
            border-radius: 16px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            transition: all 0.3s;
            margin-bottom: 1.5rem;
        }
        
        .card-modern:hover {
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
            transform: translateY(-2px);
        }
        
        .card-header-modern {
            background: transparent;
            border-bottom: 1px solid var(--gray-200);
            padding: 1.25rem 1.5rem;
            font-weight: 600;
        }
        
        /* ========== ESTADÍSTICAS ========== */
        .stats-card {
            background: white;
            border-radius: 16px;
            padding: 1.5rem;
            transition: all 0.3s;
            border: 1px solid var(--gray-200);
            position: relative;
            overflow: hidden;
        }
        
        .stats-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
        }
        
        .stats-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
        }
        
        .stats-icon {
            width: 48px;
            height: 48px;
            background: rgba(79, 70, 229, 0.1);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1rem;
        }
        
        .stats-icon i {
            font-size: 1.5rem;
            color: var(--primary);
        }
        
        .stats-number {
            font-size: 1.875rem;
            font-weight: 800;
            color: var(--gray-800);
            margin-bottom: 0.25rem;
        }
        
        .stats-label {
            font-size: 0.875rem;
            color: var(--gray-500);
        }
        
        /* ========== BOTONES ========== */
        .btn-gradient {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: white;
            border: none;
            border-radius: 10px;
            padding: 0.5rem 1.25rem;
            font-weight: 500;
            transition: all 0.3s;
        }
        
        .btn-gradient:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(79, 70, 229, 0.3);
            color: white;
        }
        
        .btn-outline-gradient {
            background: transparent;
            border: 1px solid var(--primary);
            color: var(--primary);
            border-radius: 10px;
            padding: 0.5rem 1.25rem;
            font-weight: 500;
            transition: all 0.3s;
        }
        
        .btn-outline-gradient:hover {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: white;
            transform: translateY(-2px);
        }
        
        /* ========== TOGGLE BUTTON ========== */
        .sidebar-toggle {
            background: transparent;
            border: none;
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s;
            color: var(--gray-600);
        }
        
        .sidebar-toggle:hover {
            background: var(--gray-100);
            color: var(--primary);
        }
        
        /* ========== FOOTER ========== */
        .footer {
            background: white;
            border-top: 1px solid var(--gray-200);
            padding: 1rem 0;
            margin-top: 2rem;
            color: var(--gray-500);
            font-size: 0.875rem;
        }
        
        /* ========== RESPONSIVE ========== */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                width: var(--sidebar-width);
            }
            
            .sidebar.mobile-open {
                transform: translateX(0);
            }
            
            .main-content {
                margin-left: 0;
            }
            
            .main-content.sidebar-collapsed {
                margin-left: 0;
            }
        }
        
        /* ========== SCROLLBAR ========== */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        
        ::-webkit-scrollbar-track {
            background: var(--gray-100);
        }
        
        ::-webkit-scrollbar-thumb {
            background: var(--gray-300);
            border-radius: 3px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: var(--gray-400);
        }
    </style>
    
    @stack('styles')
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-custom px-3 px-lg-4">
        <div class="container-fluid">
            <div class="d-flex align-items-center">
                @auth
                    <button class="sidebar-toggle d-none d-md-flex" id="sidebarToggle">
                        <i class="fas fa-bars"></i>
                    </button>
                    <button class="sidebar-toggle d-md-none me-2" id="mobileSidebarToggle">
                        <i class="fas fa-bars"></i>
                    </button>
                @endauth
                <a class="navbar-brand" href="{{ url('/') }}">
                    <i class="fas fa-graduation-cap me-2"></i> PIUTTEC
                </a>
            </div>
            
            <div class="d-flex align-items-center gap-2">
                @auth
                    <div class="dropdown">
                        <button class="btn btn-light rounded-circle d-flex align-items-center justify-content-center" 
                                style="width: 40px; height: 40px;" 
                                type="button" 
                                data-bs-toggle="dropdown">
                            <i class="fas fa-bell text-muted"></i>
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.6rem;">
                                3
                            </span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0" style="width: 300px;">
                            <li class="dropdown-header fw-semibold">Notificaciones</li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="#">
                                <i class="fas fa-user-plus me-2 text-primary"></i> Nuevo usuario registrado
                                <small class="d-block text-muted">Hace 5 minutos</small>
                            </a></li>
                            <li><a class="dropdown-item" href="#">
                                <i class="fas fa-edit me-2 text-success"></i> Calificaciones actualizadas
                                <small class="d-block text-muted">Hace 1 hora</small>
                            </a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-center text-primary" href="#">Ver todas</a></li>
                        </ul>
                    </div>
                    
                    <div class="dropdown">
                        <button class="btn d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown">
                            <div class="rounded-circle bg-gradient d-flex align-items-center justify-content-center text-white" 
                                 style="width: 40px; height: 40px;">
                                <i class="fas fa-user"></i>
                            </div>
                            <div class="d-none d-lg-block text-start">
                                <div class="fw-semibold small">{{ Auth::user()->username }}</div>
                                <div class="text-muted small">{{ Auth::user()->rol->nombre_rol ?? 'Usuario' }}</div>
                            </div>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                            <li><a class="dropdown-item" href="{{ route('dashboard') }}">
                                <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                            </a></li>
                            <li><a class="dropdown-item" href="#">
                                <i class="fas fa-user-circle me-2"></i> Mi Perfil
                            </a></li>
                            <li><a class="dropdown-item" href="#">
                                <i class="fas fa-cog me-2"></i> Configuración
                            </a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger">
                                        <i class="fas fa-sign-out-alt me-2"></i> Cerrar Sesión
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="btn btn-gradient">
                        <i class="fas fa-sign-in-alt me-2"></i> Iniciar Sesión
                    </a>
                    <a href="{{ route('register') }}" class="btn btn-outline-gradient">
                        <i class="fas fa-user-plus me-2"></i> Registrarse
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    @auth
    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-profile">
            <div class="profile-avatar">
                <i class="fas fa-user-graduate"></i>
                <span class="online-status"></span>
            </div>
            <div class="profile-name">{{ Auth::user()->username }}</div>
            <span class="profile-role bg-primary bg-opacity-10 text-primary">
                {{ Auth::user()->rol->nombre_rol ?? 'Usuario' }}
            </span>
        </div>
        
        <ul class="sidebar-menu nav flex-column">
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            
            @php
                $rol = Auth::user()->rol->nombre_rol ?? 'Usuario';
            @endphp
            
            @if($rol == 'Administrador')
                <li class="nav-item">
                    <a class="nav-link has-submenu {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="#" data-submenu="users-submenu">
                        <i class="fas fa-users"></i>
                        <span>Gestión de Usuarios</span>
                    </a>
                    <ul class="submenu" id="users-submenu">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.users.index') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">
                                <i class="fas fa-list"></i> Listado de Usuarios
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">
                                <i class="fas fa-user-plus"></i> Nuevo Usuario
                            </a>
                        </li>
                    </ul>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.asignaturas.*') ? 'active' : '' }}" href="{{ route('admin.asignaturas.index') }}">
                        <i class="fas fa-book"></i>
                        <span>Asignaturas</span>
                    </a>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.teacher-assignments.*') ? 'active' : '' }}" href="{{ route('admin.teacher-assignments.index') }}">
                        <i class="fas fa-chalkboard-teacher"></i>
                        <span>Asignar Docentes</span>
                    </a>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.inscripciones.*') ? 'active' : '' }}" href="{{ route('admin.inscripciones.index') }}">
                        <i class="fas fa-user-graduate"></i>
                        <span>Inscribir Alumnos</span>
                    </a>
                </li>
            @endif
            
            @if($rol == 'Docente')
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('teacher.grades') ? 'active' : '' }}" href="{{ route('teacher.grades') }}">
                        <i class="fas fa-edit"></i>
                        <span>Registro de Calificaciones</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('teacher.courses') }}">
                        <i class="fas fa-book"></i>
                        <span>Mis Cursos</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">
                        <i class="fas fa-users"></i>
                        <span>Mis Grupos</span>
                    </a>
                </li>
            @endif
            
            @if($rol == 'Alumno')
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('student.history') ? 'active' : '' }}" href="{{ route('student.history') }}">
                        <i class="fas fa-history"></i>
                        <span>Historial Académico</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('student.grades') }}">
                        <i class="fas fa-star"></i>
                        <span>Calificaciones</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">
                        <i class="fas fa-calendar-alt"></i>
                        <span>Horario de Clases</span>
                    </a>
                </li>
            @endif
            
            @if($rol == 'Administrativo')
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('administrative.carreras.*') ? 'active' : '' }}" href="{{ route('administrative.carreras.index') }}">
                        <i class="fas fa-graduation-cap"></i>
                        <span>Carreras</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('administrative.periodos.*') ? 'active' : '' }}" href="{{ route('administrative.periodos.index') }}">
                        <i class="fas fa-calendar-alt"></i>
                        <span>Periodos</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('administrative.alumnos.*') ? 'active' : '' }}" href="{{ route('administrative.alumnos.index') }}">
                        <i class="fas fa-users"></i>
                        <span>Alumnos</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.asignaturas.*') ? 'active' : '' }}" href="{{ route('admin.asignaturas.index') }}">
                        <i class="fas fa-book"></i>
                        <span>Asignaturas</span>
                    </a>
                </li>
            @endif
            
            <li class="nav-item mt-3">
                <hr class="mx-3">
            </li>
            
            <li class="nav-item">
                <a class="nav-link" href="#">
                    <i class="fas fa-question-circle"></i>
                    <span>Ayuda</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#">
                    <i class="fas fa-cog"></i>
                    <span>Configuración</span>
                </a>
            </li>
        </ul>
    </aside>
    @endauth
    
    <!-- Main Content -->
    <main class="main-content" id="mainContent">
        @yield('content')
    </main>
    
    <!-- Footer -->
    <footer class="footer">
        <div class="container-fluid text-center">
            <p class="mb-0">&copy; {{ date('Y') }} PIUTTEC - Sistema Integral de Gestión Académica. Todos los derechos reservados.</p>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <script>
        $(document).ready(function() {
            // ========== SIDEBAR TOGGLE ==========
            const sidebar = $('#sidebar');
            const mainContent = $('#mainContent');
            
            // Desktop toggle
            $('#sidebarToggle').click(function() {
                sidebar.toggleClass('collapsed');
                mainContent.toggleClass('sidebar-collapsed');
                
                // Guardar estado en localStorage
                const isCollapsed = sidebar.hasClass('collapsed');
                localStorage.setItem('sidebarCollapsed', isCollapsed);
            });
            
            // Mobile toggle
            $('#mobileSidebarToggle').click(function() {
                sidebar.toggleClass('mobile-open');
            });
            
            // Cargar estado guardado
            const savedState = localStorage.getItem('sidebarCollapsed');
            if (savedState === 'true') {
                sidebar.addClass('collapsed');
                mainContent.addClass('sidebar-collapsed');
            }
            
            // ========== SUBMENU TOGGLE ==========
            $('.has-submenu').click(function(e) {
                e.preventDefault();
                const targetId = $(this).data('submenu');
                const target = $(`#${targetId}`);
                
                // Cerrar otros submenús
                $('.submenu').not(target).removeClass('open');
                $('.has-submenu').not(this).removeClass('open');
                
                target.toggleClass('open');
                $(this).toggleClass('open');
            });
            
            // ========== CERRAR SIDEBAR EN MÓVIL AL HACER CLICK ==========
            $('.sidebar .nav-link').click(function() {
                if (window.innerWidth < 768) {
                    sidebar.removeClass('mobile-open');
                }
            });
            
            // ========== CERRAR SIDEBAR AL HACER CLICK FUERA EN MÓVIL ==========
            $(document).click(function(e) {
                if (window.innerWidth < 768) {
                    if (!sidebar.is(e.target) && sidebar.has(e.target).length === 0 && 
                        !$('#mobileSidebarToggle').is(e.target) && $('#mobileSidebarToggle').has(e.target).length === 0) {
                        sidebar.removeClass('mobile-open');
                    }
                }
            });
        });
        
        // ========== DATATABLES ==========
        window.initDataTable = function(tableId, options = {}) {
            const defaultOptions = {
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json'
                },
                pageLength: 10,
                lengthMenu: [[5, 10, 25, 50, 100], [5, 10, 25, 50, 100]],
                responsive: true,
                ...options
            };
            
            if ($.fn.DataTable.isDataTable(tableId)) {
                $(tableId).DataTable().destroy();
            }
            
            return $(tableId).DataTable(defaultOptions);
        };
        
        // ========== CONFIRMAR ELIMINACIÓN ==========
        window.confirmDelete = function(id, nombre, callback) {
            Swal.fire({
                title: '¿Estás seguro?',
                html: `¿Deseas eliminar a <strong>${nombre}</strong>?<br>Esta acción no se puede deshacer.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed && callback) {
                    callback();
                }
            });
        };
        
        // ========== NOTIFICACIONES ==========
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: '¡Éxito!',
                text: '{{ session('success') }}',
                timer: 3000,
                showConfirmButton: false,
                toast: true,
                position: 'top-end'
            });
        @endif
        
        @if(session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: '{{ session('error') }}',
                timer: 3000,
                showConfirmButton: false,
                toast: true,
                position: 'top-end'
            });
        @endif
        
        // ========== TOOLTIPS ==========
        $(document).ready(function() {
            $('[data-bs-toggle="tooltip"]').tooltip();
        });
    </script>
    
    @stack('scripts')
</body>
</html>