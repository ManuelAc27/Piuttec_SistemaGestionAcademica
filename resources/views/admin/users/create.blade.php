@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-white">
                    <h4 class="mb-0">
                        <i class="fas {{ isset($usuario) ? 'fa-edit' : 'fa-user-plus' }}"></i>
                        {{ isset($usuario) ? 'Editar Usuario' : 'Nuevo Usuario' }}
                    </h4>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ isset($usuario) ? route('admin.users.update', $usuario->id_usuario) : route('admin.users.store') }}">
                        @csrf
                        @if(isset($usuario))
                            @method('PUT')
                        @endif
                        
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label>Nombre(s)</label>
                                <input type="text" name="nombre" class="form-control @error('nombre') is-invalid @enderror" 
                                       value="{{ old('nombre', $usuario->persona->nombre ?? '') }}" required>
                                @error('nombre') <span class="invalid-feedback">{{ $message }}</span> @enderror
                            </div>
                            <div class="col-md-4 mb-3">
                                <label>Apellido Paterno</label>
                                <input type="text" name="apellido_paterno" class="form-control @error('apellido_paterno') is-invalid @enderror" 
                                       value="{{ old('apellido_paterno', $usuario->persona->apellido_paterno ?? '') }}" required>
                                @error('apellido_paterno') <span class="invalid-feedback">{{ $message }}</span> @enderror
                            </div>
                            <div class="col-md-4 mb-3">
                                <label>Apellido Materno</label>
                                <input type="text" name="apellido_materno" class="form-control" 
                                       value="{{ old('apellido_materno', $usuario->persona->apellido_materno ?? '') }}">
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label>CURP</label>
                                <input type="text" name="curp" class="form-control @error('curp') is-invalid @enderror" 
                                       maxlength="18" value="{{ old('curp', $usuario->persona->curp ?? '') }}" required>
                                @error('curp') <span class="invalid-feedback">{{ $message }}</span> @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Teléfono</label>
                                <input type="text" name="telefono" class="form-control" 
                                       value="{{ old('telefono', $usuario->persona->telefono ?? '') }}">
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label>Correo Institucional</label>
                            <input type="email" name="correo_institucional" class="form-control @error('correo_institucional') is-invalid @enderror" 
                                   value="{{ old('correo_institucional', $usuario->persona->correo_institucional ?? '') }}" required>
                            @error('correo_institucional') <span class="invalid-feedback">{{ $message }}</span> @enderror
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label>Usuario</label>
                                <input type="text" name="username" class="form-control @error('username') is-invalid @enderror" 
                                       value="{{ old('username', $usuario->username ?? '') }}" required>
                                @error('username') <span class="invalid-feedback">{{ $message }}</span> @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Rol</label>
                                <select name="id_rol" class="form-control @error('id_rol') is-invalid @enderror" required>
                                    <option value="">Seleccione un rol</option>
                                    @foreach($roles ?? [] as $rol)
                                        <option value="{{ $rol->id_rol }}" {{ old('id_rol', $usuario->id_rol ?? '') == $rol->id_rol ? 'selected' : '' }}>
                                            {{ $rol->nombre_rol }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('id_rol') <span class="invalid-feedback">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label>Contraseña</label>
                                <input type="password" name="password" class="form-control @error('password') is-invalid @enderror">
                                @error('password') <span class="invalid-feedback">{{ $message }}</span> @enderror
                                @if(isset($usuario))
                                    <small class="text-muted">Dejar en blanco para mantener la contraseña actual</small>
                                @endif
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Confirmar Contraseña</label>
                                <input type="password" name="password_confirmation" class="form-control">
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> {{ isset($usuario) ? 'Actualizar' : 'Guardar' }}
                        </button>
                        <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Cancelar
                        </a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection