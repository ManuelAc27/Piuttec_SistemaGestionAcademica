@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header bg-white">
            <div class="d-flex justify-content-between align-items-center">
                <h4 class="mb-0"><i class="fas fa-users"></i> Gestión de Usuarios</h4>
                <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Nuevo Usuario
                </a>
            </div>
        </div>
        <div class="card-body">
            <table class="table table-hover datatable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Usuario</th>
                        <th>Nombre Completo</th>
                        <th>Email</th>
                        <th>Rol</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($usuarios ?? [] as $usuario)
                    <tr>
                        <td>{{ $usuario->id_usuario }}</td>
                        <td>{{ $usuario->username }}</td>
                        <td>{{ $usuario->persona->nombre ?? 'N/A' }} {{ $usuario->persona->apellido_paterno ?? '' }}</td>
                        <td>{{ $usuario->persona->correo_institucional ?? 'N/A' }}</td>
                        <td>
                            <span class="badge bg-info">{{ $usuario->rol->nombre_rol ?? 'Sin rol' }}</span>
                        </td>
                        <td>
                            @if($usuario->activo && !$usuario->bloqueado)
                                <span class="badge bg-success">Activo</span>
                            @elseif($usuario->bloqueado)
                                <span class="badge bg-danger">Bloqueado</span>
                            @else
                                <span class="badge bg-warning">Inactivo</span>
                            @endif
                        </td>
                        <td>
                            <div class="btn-group" role="group">
                                <a href="{{ route('admin.users.edit', $usuario->id_usuario) }}" class="btn btn-sm btn-warning" title="Editar">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete({{ $usuario->id_usuario }}, '{{ $usuario->username }}')" title="Eliminar">
                                    <i class="fas fa-trash"></i>
                                </button>
                                <form id="delete-form-{{ $usuario->id_usuario }}" action="{{ route('admin.users.destroy', $usuario->id_usuario) }}" method="POST" style="display: none;">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection