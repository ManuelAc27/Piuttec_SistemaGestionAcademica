
@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center align-items-center" style="min-height: 80vh;">
        <div class="col-md-8">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-transparent text-center pt-4">
                    <i class="fas fa-user-plus fa-3x" style="color: var(--primary);"></i>
                    <h3 class="mt-2">Crear Cuenta</h3>
                    <p class="text-muted">Regístrate en PIUTTEC</p>
                </div>
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('register.post') }}">
                        @csrf
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label>Nombre(s)</label>
                                <input type="text" name="nombre" class="form-control @error('nombre') is-invalid @enderror" 
                                       value="{{ old('nombre') }}" required>
                                @error('nombre') <span class="invalid-feedback">{{ $message }}</span> @enderror
                            </div>
                            <div class="col-md-4 mb-3">
                                <label>Apellido Paterno</label>
                                <input type="text" name="apellido_paterno" class="form-control @error('apellido_paterno') is-invalid @enderror" 
                                       value="{{ old('apellido_paterno') }}" required>
                                @error('apellido_paterno') <span class="invalid-feedback">{{ $message }}</span> @enderror
                            </div>
                            <div class="col-md-4 mb-3">
                                <label>Apellido Materno</label>
                                <input type="text" name="apellido_materno" class="form-control @error('apellido_materno') is-invalid @enderror" 
                                       value="{{ old('apellido_materno') }}">
                                @error('apellido_materno') <span class="invalid-feedback">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label>CURP</label>
                                <input type="text" name="curp" class="form-control @error('curp') is-invalid @enderror" 
                                       maxlength="18" value="{{ old('curp') }}" required>
                                @error('curp') <span class="invalid-feedback">{{ $message }}</span> @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Teléfono</label>
                                <input type="text" name="telefono" class="form-control @error('telefono') is-invalid @enderror" 
                                       value="{{ old('telefono') }}">
                                @error('telefono') <span class="invalid-feedback">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label>Correo Institucional</label>
                            <input type="email" name="correo_institucional" class="form-control @error('correo_institucional') is-invalid @enderror" 
                                   value="{{ old('correo_institucional') }}" required>
                            @error('correo_institucional') <span class="invalid-feedback">{{ $message }}</span> @enderror
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label>Usuario</label>
                                <input type="text" name="username" class="form-control @error('username') is-invalid @enderror" 
                                       value="{{ old('username') }}" required>
                                @error('username') <span class="invalid-feedback">{{ $message }}</span> @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Fecha Nacimiento</label>
                                <input type="date" name="fecha_nacimiento" class="form-control @error('fecha_nacimiento') is-invalid @enderror" 
                                       value="{{ old('fecha_nacimiento') }}">
                                @error('fecha_nacimiento') <span class="invalid-feedback">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label>Contraseña</label>
                                <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                                @error('password') <span class="invalid-feedback">{{ $message }}</span> @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Confirmar Contraseña</label>
                                <input type="password" name="password_confirmation" class="form-control" required>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-gradient w-100 py-2">
                            <i class="fas fa-check-circle"></i> Registrarse
                        </button>
                    </form>
                </div>
                <div class="card-footer bg-transparent text-center">
                    <p class="mb-0">¿Ya tienes cuenta? <a href="{{ route('login') }}" class="text-decoration-none">Inicia sesión</a></p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection