@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-lg">
                <div class="card-header bg-white border-bottom-0 pt-4">
                    <h4 class="mb-0 text-primary">
                        <i class="fas fa-user-edit me-2"></i>Editar Usuario
                    </h4>
                    <p class="text-muted mt-2">Modifica la información del usuario</p>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.users.update', $usuario->id_usuario) }}">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-bold">Nombre(s)</label>
                                <input type="text" name="nombre" class="form-control @error('nombre') is-invalid @enderror" 
                                       value="{{ old('nombre', $usuario->persona->nombre ?? '') }}" required>
                                @error('nombre')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-bold">Apellido Paterno</label>
                                <input type="text" name="apellido_paterno" class="form-control @error('apellido_paterno') is-invalid @enderror" 
                                       value="{{ old('apellido_paterno', $usuario->persona->apellido_paterno ?? '') }}" required>
                                @error('apellido_paterno')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-bold">Apellido Materno</label>
                                <input type="text" name="apellido_materno" class="form-control" 
                                       value="{{ old('apellido_materno', $usuario->persona->apellido_materno ?? '') }}">
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">CURP</label>
                                <input type="text" name="curp" class="form-control @error('curp') is-invalid @enderror" 
                                       value="{{ old('curp', $usuario->persona->curp ?? '') }}" required readonly>
                                @error('curp')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                                <small class="text-muted">La CURP no se puede modificar</small>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Teléfono</label>
                                <input type="text" name="telefono" class="form-control" 
                                       value="{{ old('telefono', $usuario->persona->telefono ?? '') }}">
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Correo Institucional</label>
                            <input type="email" name="correo_institucional" class="form-control @error('correo_institucional') is-invalid @enderror" 
                                   value="{{ old('correo_institucional', $usuario->persona->correo_institucional ?? '') }}" required>
                            @error('correo_institucional')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Usuario</label>
                                <input type="text" name="username" class="form-control @error('username') is-invalid @enderror" 
                                       value="{{ old('username', $usuario->username ?? '') }}" required readonly>
                                @error('username')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                                <small class="text-muted">El nombre de usuario no se puede modificar</small>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Rol</label>
                                <select name="id_rol" class="form-select @error('id_rol') is-invalid @enderror" required>
                                    <option value="">Seleccione un rol</option>
                                    @foreach($roles as $rol)
                                        <option value="{{ $rol->id_rol }}" {{ old('id_rol', $usuario->id_rol ?? '') == $rol->id_rol ? 'selected' : '' }}>
                                            {{ $rol->nombre_rol }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('id_rol')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Nueva Contraseña</label>
                                <input type="password" name="password" class="form-control @error('password') is-invalid @enderror">
                                @error('password')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                                <small class="text-muted">Dejar en blanco para mantener la contraseña actual</small>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Confirmar Contraseña</label>
                                <input type="password" name="password_confirmation" class="form-control">
                            </div>
                        </div>
                        
                        <div class="d-flex gap-2 mt-4">
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="fas fa-save me-2"></i>Actualizar Usuario
                            </button>
                            <a href="{{ route('admin.users.index') }}" class="btn btn-secondary px-4">
                                <i class="fas fa-arrow-left me-2"></i>Cancelar
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection