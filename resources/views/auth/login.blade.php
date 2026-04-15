{{-- resources/views/auth/login.blade.php --}}
@extends('layouts.app')

@section('content')
<style>
    :root {
        --primary: #4f46e5;
        --primary-dark: #4338ca;
        --primary-light: #818cf8;
        --secondary: #0f172a;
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

    .login-container {
        min-height: 100vh;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        position: relative;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 1.5rem;
    }

    /* Elementos decorativos de fondo */
    .login-container::before {
        content: '';
        position: absolute;
        top: -10%;
        left: -5%;
        width: 500px;
        height: 500px;
        background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0) 70%);
        border-radius: 50%;
        animation: float 20s infinite ease-in-out;
    }

    .login-container::after {
        content: '';
        position: absolute;
        bottom: -10%;
        right: -5%;
        width: 600px;
        height: 600px;
        background: radial-gradient(circle, rgba(255,255,255,0.08) 0%, rgba(255,255,255,0) 70%);
        border-radius: 50%;
        animation: float 15s infinite ease-in-out reverse;
    }

    @keyframes float {
        0%, 100% { transform: translate(0, 0) rotate(0deg); }
        50% { transform: translate(30px, 20px) rotate(5deg); }
    }

    /* Tarjeta principal */
    .login-card {
        background: rgba(255, 255, 255, 0.98);
        backdrop-filter: blur(10px);
        border-radius: 32px;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        overflow: hidden;
        width: 100%;
        max-width: 480px;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        animation: slideUp 0.6s ease-out;
    }

    .login-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 30px 60px -15px rgba(0, 0, 0, 0.3);
    }

    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Header con diseño moderno */
    .login-header {
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
        padding: 2rem;
        text-align: center;
        position: relative;
        overflow: hidden;
    }

    .login-header::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0) 70%);
        animation: pulse 8s infinite;
    }

    @keyframes pulse {
        0%, 100% { transform: scale(1); opacity: 0.5; }
        50% { transform: scale(1.1); opacity: 0.8; }
    }

    .login-icon {
        width: 80px;
        height: 80px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1rem;
        backdrop-filter: blur(10px);
        animation: bounce 2s infinite;
    }

    @keyframes bounce {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-10px); }
    }

    .login-icon i {
        font-size: 3rem;
        color: white;
    }

    .login-header h3 {
        color: white;
        font-weight: 800;
        margin-bottom: 0.5rem;
        font-size: 1.75rem;
    }

    .login-header p {
        color: rgba(255, 255, 255, 0.9);
        margin-bottom: 0;
        font-size: 0.875rem;
    }

    /* Campos de formulario mejorados */
    .form-floating-group {
        position: relative;
        margin-bottom: 1.5rem;
    }

    .input-group-modern {
        position: relative;
        display: flex;
        align-items: center;
    }

    .input-icon {
        position: absolute;
        left: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--gray-600);
        z-index: 10;
        font-size: 1rem;
        transition: all 0.3s;
    }

    .form-control-modern {
        width: 100%;
        padding: 12px 15px 12px 45px;
        border: 2px solid var(--gray-200);
        border-radius: 12px;
        font-size: 0.95rem;
        transition: all 0.3s;
        background: white;
    }

    .form-control-modern:focus {
        outline: none;
        border-color: var(--primary);
        box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
    }

    .form-control-modern.is-invalid {
        border-color: var(--danger);
    }

    .password-toggle {
        position: absolute;
        right: 15px;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        color: var(--gray-600);
        cursor: pointer;
        z-index: 10;
        transition: color 0.3s;
    }

    .password-toggle:hover {
        color: var(--primary);
    }

    /* Checkbox personalizado */
    .checkbox-custom {
        display: flex;
        align-items: center;
        cursor: pointer;
        user-select: none;
    }

    .checkbox-custom input {
        position: absolute;
        opacity: 0;
        cursor: pointer;
        height: 0;
        width: 0;
    }

    .checkmark {
        width: 20px;
        height: 20px;
        background-color: white;
        border: 2px solid var(--gray-200);
        border-radius: 6px;
        margin-right: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s;
    }

    .checkbox-custom:hover input ~ .checkmark {
        border-color: var(--primary);
    }

    .checkbox-custom input:checked ~ .checkmark {
        background-color: var(--primary);
        border-color: var(--primary);
    }

    .checkmark:after {
        content: '\f00c';
        font-family: 'Font Awesome 6 Free';
        font-weight: 900;
        font-size: 12px;
        color: white;
        display: none;
    }

    .checkbox-custom input:checked ~ .checkmark:after {
        display: block;
    }

    /* Botón principal */
    .btn-login {
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
        color: white;
        border: none;
        padding: 12px;
        border-radius: 12px;
        font-weight: 600;
        font-size: 1rem;
        width: 100%;
        transition: all 0.3s;
        position: relative;
        overflow: hidden;
    }

    .btn-login:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px -5px rgba(79, 70, 229, 0.4);
        color: white;
    }

    .btn-login:active {
        transform: translateY(0);
    }

    /* Enlaces */
    .forgot-link, .register-link {
        color: var(--gray-600);
        transition: color 0.3s;
        font-size: 0.875rem;
    }

    .forgot-link:hover, .register-link:hover {
        color: var(--primary);
    }

    /* Separador */
    .divider {
        display: flex;
        align-items: center;
        text-align: center;
        margin: 1.5rem 0;
    }

    .divider::before,
    .divider::after {
        content: '';
        flex: 1;
        border-bottom: 1px solid var(--gray-200);
    }

    .divider span {
        padding: 0 1rem;
        color: var(--gray-600);
        font-size: 0.875rem;
    }

    /* Alertas mejoradas */
    .alert-custom {
        border-radius: 12px;
        border: none;
        padding: 1rem;
        margin-bottom: 1.5rem;
        animation: shake 0.5s ease-in-out;
    }

    @keyframes shake {
        0%, 100% { transform: translateX(0); }
        25% { transform: translateX(-5px); }
        75% { transform: translateX(5px); }
    }

    /* Responsive */
    @media (max-width: 768px) {
        .login-card {
            max-width: 100%;
        }
        
        .login-header {
            padding: 1.5rem;
        }
        
        .login-icon {
            width: 60px;
            height: 60px;
        }
        
        .login-icon i {
            font-size: 2rem;
        }
    }
</style>

<div class="login-container">
    <div class="login-card">
        <div class="login-header">
            <div class="login-icon">
                <i class="fas fa-graduation-cap"></i>
            </div>
            <h3>Bienvenido</h3>
            <p>Inicia sesión para acceder a tu cuenta</p>
        </div>

        <div class="p-4 p-md-5">
            @if(session('error'))
                <div class="alert alert-custom alert-danger">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-custom alert-danger">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.post') }}" id="loginForm">
                @csrf
                
                <div class="form-floating-group">
                    <div class="input-group-modern">
                        <i class="fas fa-user input-icon"></i>
                        <input type="text" 
                               name="username" 
                               class="form-control-modern @error('username') is-invalid @enderror" 
                               placeholder="Usuario o correo electrónico"
                               value="{{ old('username') }}" 
                               required 
                               autofocus>
                    </div>
                    @error('username')
                        <div class="text-danger small mt-1">
                            <i class="fas fa-info-circle"></i> {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="form-floating-group">
                    <div class="input-group-modern">
                        <i class="fas fa-lock input-icon"></i>
                        <input type="password" 
                               name="password" 
                               id="password"
                               class="form-control-modern @error('password') is-invalid @enderror" 
                               placeholder="Contraseña"
                               required>
                        <button type="button" class="password-toggle" id="togglePassword">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    @error('password')
                        <div class="text-danger small mt-1">
                            <i class="fas fa-info-circle"></i> {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <label class="checkbox-custom">
                        <input type="checkbox" name="remember" id="remember">
                        <span class="checkmark"></span>
                        <span class="text-muted small">Recordarme</span>
                    </label>
                    <a href="#" class="forgot-link text-decoration-none">
                        <i class="fas fa-key"></i> ¿Olvidaste tu contraseña?
                    </a>
                </div>

                <button type="submit" class="btn-login">
                    <i class="fas fa-sign-in-alt me-2"></i>
                    Iniciar Sesión
                </button>

                <div class="divider">

                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Mostrar/ocultar contraseña con animación
    const togglePassword = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');
    
    togglePassword.addEventListener('click', function() {
        const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordInput.setAttribute('type', type);
        const icon = this.querySelector('i');
        icon.classList.toggle('fa-eye');
        icon.classList.toggle('fa-eye-slash');
        
        // Animación sutil
        passwordInput.style.transform = 'scale(1.02)';
        setTimeout(() => {
            passwordInput.style.transform = 'scale(1)';
        }, 200);
    });
    
    // Efecto de enfoque en campos
    const inputs = document.querySelectorAll('.form-control-modern');
    inputs.forEach(input => {
        input.addEventListener('focus', function() {
            this.parentElement.style.transform = 'scale(1.01)';
        });
        input.addEventListener('blur', function() {
            this.parentElement.style.transform = 'scale(1)';
        });
    });
    
    // Prevenir envío múltiple del formulario
    document.getElementById('loginForm').addEventListener('submit', function() {
        const submitBtn = document.querySelector('.btn-login');
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Iniciando sesión...';
    });
</script>
@endpush
@endsection