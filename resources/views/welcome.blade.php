{{-- resources/views/welcome.blade.php --}}
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="PIUTTEC - Sistema Integral de Gestión Académica del siglo XXI">
    <title>PIUTTEC | Sistema de Gestión Académica</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,600;14..32,700;14..32,800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #4f46e5;
            --primary-dark: #4338ca;
            --primary-light: #818cf8;
            --secondary: #0f172a;
            --accent: #f59e0b;
            --success: #10b981;
            --danger: #ef4444;
            --gray-50: #f8fafc;
            --gray-100: #f1f5f9;
            --gray-200: #e2e8f0;
            --gray-600: #475569;
            --gray-700: #334155;
            --gray-800: #1e293b;
            --gray-900: #0f172a;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            color: var(--gray-800);
            overflow-x: hidden;
        }
        
        /* Navbar Moderna */
        .navbar {
            background: rgba(15, 23, 42, 0.95);
            backdrop-filter: blur(10px);
            padding: 1rem 0;
            transition: all 0.3s ease;
        }
        
        .navbar-brand {
            font-weight: 800;
            font-size: 1.5rem;
            letter-spacing: -0.5px;
            background: linear-gradient(135deg, #fff 0%, var(--primary-light) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .nav-link {
            font-weight: 500;
            margin: 0 0.5rem;
            transition: all 0.3s;
            position: relative;
        }
        
        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 50%;
            transform: translateX(-50%);
            width: 0;
            height: 2px;
            background: linear-gradient(90deg, var(--primary), var(--primary-light));
            transition: width 0.3s;
        }
        
        .nav-link:hover::after {
            width: 80%;
        }
        
        /* Hero Section Mejorada */
        .hero {
            position: relative;
            background: linear-gradient(135deg, var(--secondary) 0%, var(--primary-dark) 50%, var(--primary) 100%);
            color: white;
            padding: 120px 0;
            overflow: hidden;
        }
        
        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="rgba(255,255,255,0.05)" d="M0,96L48,112C96,128,192,160,288,160C384,160,480,128,576,122.7C672,117,768,139,864,154.7C960,171,1056,181,1152,165.3C1248,149,1344,107,1392,85.3L1440,64L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path></svg>') no-repeat bottom;
            background-size: cover;
            opacity: 0.3;
        }
        
        .hero-content {
            position: relative;
            z-index: 2;
        }
        
        .hero h1 {
            font-size: 3.5rem;
            font-weight: 800;
            margin-bottom: 1.5rem;
            background: linear-gradient(135deg, #fff, var(--primary-light));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        /* Tarjetas de Estadísticas */
        .stats-card {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            text-align: center;
            box-shadow: 0 20px 35px -10px rgba(0,0,0,0.1);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border: 1px solid var(--gray-200);
            position: relative;
            overflow: hidden;
        }
        
        .stats-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--primary), var(--primary-light));
        }
        
        .stats-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 25px 40px -12px rgba(79, 70, 229, 0.2);
        }
        
        .stats-icon {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }
        
        .stats-number {
            font-size: 2.5rem;
            font-weight: 800;
            color: var(--primary);
            margin-bottom: 0.5rem;
        }
        
        /* Tarjetas de Características */
        .feature-card {
            border: none;
            border-radius: 20px;
            padding: 2rem;
            text-align: center;
            transition: all 0.3s ease;
            background: white;
            box-shadow: 0 10px 30px -5px rgba(0,0,0,0.05);
            border: 1px solid var(--gray-200);
            height: 100%;
        }
        
        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px -10px rgba(79, 70, 229, 0.15);
            border-color: var(--primary-light);
        }
        
        .feature-icon {
            width: 80px;
            height: 80px;
            margin: 0 auto 1.5rem;
            background: linear-gradient(135deg, var(--primary-light), var(--primary));
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .feature-icon i {
            font-size: 2.5rem;
            color: white;
        }
        
        /* Tarjetas de Roles */
        .role-card {
            border: none;
            border-radius: 20px;
            padding: 1.5rem;
            transition: all 0.3s ease;
            background: white;
            box-shadow: 0 10px 30px -5px rgba(0,0,0,0.08);
            height: 100%;
        }
        
        .role-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px -10px rgba(0,0,0,0.15);
        }
        
        .role-header {
            text-align: center;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid var(--gray-200);
        }
        
        .role-icon {
            width: 70px;
            height: 70px;
            margin: 0 auto 1rem;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            color: white;
        }
        
        .role-list {
            list-style: none;
            padding: 0;
        }
        
        .role-list li {
            padding: 0.5rem 0;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .role-list i {
            color: var(--success);
            font-size: 0.875rem;
        }
        
        /* Botones Mejorados */
        .btn-primary-custom {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
            border: none;
            padding: 12px 32px;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s;
            box-shadow: 0 4px 15px rgba(79, 70, 229, 0.3);
        }
        
        .btn-primary-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(79, 70, 229, 0.4);
            color: white;
        }
        
        .btn-outline-custom {
            background: transparent;
            border: 2px solid white;
            color: white;
            padding: 10px 28px;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .btn-outline-custom:hover {
            background: white;
            color: var(--primary);
            transform: translateY(-2px);
        }
        
        /* Sección de Llamada a la Acción */
        .cta-section {
            background: linear-gradient(135deg, var(--secondary), var(--primary-dark));
            border-radius: 30px;
            padding: 4rem;
            margin: 3rem auto;
            position: relative;
            overflow: hidden;
        }
        
        .cta-section::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 300px;
            height: 300px;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0) 70%);
            border-radius: 50%;
        }
        
        /* Footer Moderno */
        .footer {
            background: var(--gray-900);
            color: var(--gray-400);
            padding: 4rem 0 2rem;
        }
        
        .footer h5 {
            color: white;
            font-weight: 700;
            margin-bottom: 1.5rem;
        }
        
        .footer a {
            color: var(--gray-400);
            text-decoration: none;
            transition: color 0.3s;
        }
        
        .footer a:hover {
            color: var(--primary-light);
        }
        
        .social-icons a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 35px;
            height: 35px;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
            margin-right: 10px;
            transition: all 0.3s;
        }
        
        .social-icons a:hover {
            background: var(--primary);
            transform: translateY(-3px);
        }
        
        /* Animaciones */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .animate-fadeInUp {
            animation: fadeInUp 0.8s ease-out;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .hero h1 {
                font-size: 2rem;
            }
            
            .stats-number {
                font-size: 1.8rem;
            }
            
            .cta-section {
                padding: 2rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="fas fa-graduation-cap me-2"></i> PIUTTEC
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item"><a class="nav-link" href="#inicio">Inicio</a></li>
                    <li class="nav-item"><a class="nav-link" href="#caracteristicas">Características</a></li>
                    <li class="nav-item"><a class="nav-link" href="#roles">Roles</a></li>
                    <li class="nav-item"><a class="nav-link" href="#contacto">Contacto</a></li>
                </ul>
                <a href="{{ route('login') }}" class="btn btn-primary-custom">
                    <i class="fas fa-sign-in-alt me-2"></i>Iniciar Sesión
                </a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero" id="inicio">
        <div class="container hero-content">
            <div class="row align-items-center">
                <div class="col-lg-7 text-center text-lg-start animate-fadeInUp">
                    <h1>Gestión Académica Inteligente para el Futuro</h1>
                    <p class="lead mb-4">PIUTTEC transforma la administración educativa con tecnología de vanguardia, seguridad y facilidad de uso.</p>
                    <div class="d-flex gap-3 justify-content-center justify-content-lg-start">
                        <a href="{{ route('login') }}" class="btn btn-primary-custom">
                            <i class="fas fa-rocket me-2"></i>Comenzar Ahora
                        </a>
                    </div>
                </div>
                <div class="col-lg-5 d-none d-lg-block">
                    <div class="text-center">
                        <i class="fas fa-chalkboard-user fa-8x" style="opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="container position-relative" style="margin-top: -60px;">
        <div class="row g-4">
            <div class="col-md-3">
                <div class="stats-card">
                    <div class="stats-icon">
                        <i class="fas fa-users" style="color: var(--primary);"></i>
                    </div>
                    <div class="stats-number">1,500+</div>
                    <p class="text-muted mb-0">Estudiantes Activos</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card">
                    <div class="stats-icon">
                        <i class="fas fa-chalkboard-user" style="color: var(--success);"></i>
                    </div>
                    <div class="stats-number">200+</div>
                    <p class="text-muted mb-0">Docentes Calificados</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card">
                    <div class="stats-icon">
                        <i class="fas fa-book" style="color: var(--accent);"></i>
                    </div>
                    <div class="stats-number">50+</div>
                    <p class="text-muted mb-0">Programas Educativos</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card">
                    <div class="stats-icon">
                        <i class="fas fa-star" style="color: var(--danger);"></i>
                    </div>
                    <div class="stats-number">98%</div>
                    <p class="text-muted mb-0">Satisfacción General</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="container my-5 py-5" id="caracteristicas">
        <div class="text-center mb-5">
            <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 mb-3">¿Por qué elegirnos?</span>
            <h2 class="display-6 fw-bold">Características que Marcan la Diferencia</h2>
            <p class="text-muted">Tecnología avanzada para una gestión académica excepcional</p>
        </div>
        <div class="row g-4">
            <div class="col-md-3">
                <div class="feature-card">
                    <div class="feature-icon mx-auto">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h5 class="fw-bold">Seguridad Total</h5>
                    <p class="text-muted small">Autenticación multifactor y encriptación de datos para máxima protección</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="feature-card">
                    <div class="feature-icon mx-auto">
                        <i class="fas fa-cloud-arrow-up"></i>
                    </div>
                    <h5 class="fw-bold">Cloud Native</h5>
                    <p class="text-muted small">Acceso desde cualquier lugar, en cualquier momento y dispositivo</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="feature-card">
                    <div class="feature-icon mx-auto">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h5 class="fw-bold">Analytics Avanzado</h5>
                    <p class="text-muted small">Reportes dinámicos y dashboards interactivos en tiempo real</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="feature-card">
                    <div class="feature-icon mx-auto">
                        <i class="fas fa-mobile-alt"></i>
                    </div>
                    <h5 class="fw-bold">Diseño Adaptable</h5>
                    <p class="text-muted small">Experiencia perfecta en desktop, tablet y móvil</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Roles Section -->
    <section class="bg-light py-5" id="roles">
        <div class="container py-4">
            <div class="text-center mb-5">
                <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 mb-3">Funcionalidades Específicas</span>
                <h2 class="display-6 fw-bold">Soluciones para Cada Rol</h2>
                <p class="text-muted">Diseñado pensando en las necesidades específicas de cada usuario</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="role-card">
                        <div class="role-header">
                            <div class="role-icon" style="background: linear-gradient(135deg, var(--primary), var(--primary-dark));">
                                <i class="fas fa-user-shield"></i>
                            </div>
                            <h4 class="fw-bold mb-0">Administrador</h4>
                            <small class="text-muted">Control total del sistema</small>
                        </div>
                        <ul class="role-list">
                            <li><i class="fas fa-check-circle"></i> Gestión completa de usuarios</li>
                            <li><i class="fas fa-check-circle"></i> Asignación de docentes y grupos</li>
                            <li><i class="fas fa-check-circle"></i> Proceso de inscripción automatizado</li>
                            <li><i class="fas fa-check-circle"></i> Reportes ejecutivos</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="role-card">
                        <div class="role-header">
                            <div class="role-icon" style="background: linear-gradient(135deg, var(--success), #059669);">
                                <i class="fas fa-chalkboard-user"></i>
                            </div>
                            <h4 class="fw-bold mb-0">Docente</h4>
                            <small class="text-muted">Herramientas pedagógicas</small>
                        </div>
                        <ul class="role-list">
                            <li><i class="fas fa-check-circle"></i> Registro de calificaciones</li>
                            <li><i class="fas fa-check-circle"></i> Gestión de grupos asignados</li>
                            <li><i class="fas fa-check-circle"></i> Visualización de cursos activos</li>
                            <li><i class="fas fa-check-circle"></i> Seguimiento de estudiantes</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="role-card">
                        <div class="role-header">
                            <div class="role-icon" style="background: linear-gradient(135deg, var(--accent), #ea580c);">
                                <i class="fas fa-user-graduate"></i>
                            </div>
                            <h4 class="fw-bold mb-0">Alumno</h4>
                            <small class="text-muted">Experiencia personalizada</small>
                        </div>
                        <ul class="role-list">
                            <li><i class="fas fa-check-circle"></i> Consulta de historial académico</li>
                            <li><i class="fas fa-check-circle"></i> Visualización de calificaciones</li>
                            <li><i class="fas fa-check-circle"></i> Horarios y asignaturas</li>
                            <li><i class="fas fa-check-circle"></i> Notificaciones personalizadas</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <div class="container">
        <div class="cta-section text-center text-white">
            <h3 class="fw-bold mb-3">¿Listo para Transformar la Gestión Académica?</h3>
            <p class="mb-4 opacity-75">Únete a más de 50 instituciones que confían en PIUTTEC</p>
            <a href="{{ route('login') }}" class="btn btn-light btn-lg px-5 py-3 fw-bold" style="border-radius: 50px; color: var(--primary);">
                <i class="fas fa-arrow-right me-2"></i>Comenzar Ahora
            </a>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer" id="contacto">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-4">
                    <h5><i class="fas fa-graduation-cap me-2"></i>PIUTTEC</h5>
                    <p class="small">Sistema Integral de Gestión Académica con tecnología de punta para instituciones educativas modernas.</p>
                    <div class="social-icons mt-3">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
                <div class="col-md-2">
                    <h5>Navegación</h5>
                    <ul class="list-unstyled small">
                        <li class="mb-2"><a href="#inicio">Inicio</a></li>
                        <li class="mb-2"><a href="#caracteristicas">Características</a></li>
                        <li class="mb-2"><a href="#roles">Roles</a></li>
                        <li class="mb-2"><a href="#">Blog</a></li>
                    </ul>
                </div>
                <div class="col-md-3">
                    <h5>Soporte</h5>
                    <ul class="list-unstyled small">
                        <li class="mb-2"><a href="#">Centro de Ayuda</a></li>
                        <li class="mb-2"><a href="#">Documentación</a></li>
                        <li class="mb-2"><a href="#">API</a></li>
                        <li class="mb-2"><a href="#">Estado del Sistema</a></li>
                    </ul>
                </div>
                <div class="col-md-3">
                    <h5>Contacto</h5>
                    <ul class="list-unstyled small">
                        <li class="mb-2"><i class="fas fa-envelope me-2"></i> info@piuttec.edu.mx</li>
                        <li class="mb-2"><i class="fas fa-phone me-2"></i> (55) 1234-5678</li>
                        <li class="mb-2"><i class="fas fa-map-marker-alt me-2"></i> CDMX, México</li>
                        <li class="mb-2"><i class="fas fa-clock me-2"></i> Lun-Vie 9am-6pm</li>
                    </ul>
                </div>
            </div>
            <hr class="my-4" style="background: rgba(255,255,255,0.1);">
            <div class="text-center small">
                <p class="mb-0">&copy; 2024 PIUTTEC - Todos los derechos reservados</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Smooth scroll para enlaces internos
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            });
        });

        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.style.background = 'rgba(15, 23, 42, 0.98)';
                navbar.style.boxShadow = '0 2px 20px rgba(0,0,0,0.1)';
            } else {
                navbar.style.background = 'rgba(15, 23, 42, 0.95)';
                navbar.style.boxShadow = 'none';
            }
        });
    </script>
</body>
</html>