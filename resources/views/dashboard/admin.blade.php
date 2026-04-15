@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <!-- Welcome Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-lg" style="background: linear-gradient(135deg, #4361ee, #3f37c9);">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <i class="fas fa-user-shield fa-4x text-white opacity-75"></i>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h2 class="text-white mb-1 fw-bold">
                                ¡Bienvenido, {{ Auth::user()->persona->nombre ?? Auth::user()->username }}!
                            </h2>
                            <p class="text-white-50 mb-0 fs-5">Panel de Administración - Control total del sistema</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm stats-card">
                <div class="card-body text-center">
                    <div class="rounded-circle bg-primary bg-opacity-10 d-inline-flex p-3 mb-3">
                        <i class="fas fa-users fa-3x text-primary"></i>
                    </div>
                    <h2 class="fw-bold mb-0">{{ \App\Models\Usuario::count() }}</h2>
                    <p class="text-muted mb-0">Total Usuarios</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm stats-card">
                <div class="card-body text-center">
                    <div class="rounded-circle bg-success bg-opacity-10 d-inline-flex p-3 mb-3">
                        <i class="fas fa-chalkboard-teacher fa-3x text-success"></i>
                    </div>
                    <h2 class="fw-bold mb-0">{{ \App\Models\Docente::count() ?? 0 }}</h2>
                    <p class="text-muted mb-0">Docentes</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm stats-card">
                <div class="card-body text-center">
                    <div class="rounded-circle bg-warning bg-opacity-10 d-inline-flex p-3 mb-3">
                        <i class="fas fa-user-graduate fa-3x text-warning"></i>
                    </div>
                    <h2 class="fw-bold mb-0">{{ \App\Models\Alumno::count() ?? 0 }}</h2>
                    <p class="text-muted mb-0">Alumnos</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm stats-card">
                <div class="card-body text-center">
                    <div class="rounded-circle bg-info bg-opacity-10 d-inline-flex p-3 mb-3">
                        <i class="fas fa-book fa-3x text-info"></i>
                    </div>
                    <h2 class="fw-bold mb-0">{{ \App\Models\Asignatura::count() ?? 0 }}</h2>
                    <p class="text-muted mb-0">Asignaturas</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Quick Actions -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom-0 pt-4">
                    <h5 class="mb-0 text-primary"><i class="fas fa-rocket"></i> Acciones Rápidas</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <a href="{{ route('admin.users.index') }}" class="btn btn-primary w-100 py-3">
                                <i class="fas fa-users me-2"></i> Gestionar Usuarios
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="{{ route('admin.asignaturas.index') }}" class="btn btn-info w-100 py-3 text-white">
                                <i class="fas fa-book me-2"></i> Gestionar Asignaturas
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="{{ route('admin.teacher-assignments.index') }}" class="btn btn-success w-100 py-3">
                                <i class="fas fa-chalkboard-teacher me-2"></i> Asignar Docentes
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="{{ route('admin.inscripciones.index') }}" class="btn btn-warning w-100 py-3">
                                <i class="fas fa-user-graduate me-2"></i> Inscribir Alumnos
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Recent Users Table -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom-0 pt-4">
                    <h5 class="mb-0 text-primary"><i class="fas fa-history"></i> Últimos Usuarios Registrados</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle" id="usuariosTable">
                            <thead class="table-light">
                                <tr>
                                    <th>ID</th>
                                    <th>Usuario</th>
                                    <th>Nombre Completo</th>
                                    <th>Correo Electrónico</th>
                                    <th>Rol</th>
                                    <th>Estado</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach(\App\Models\Usuario::with('persona', 'rol')->latest('id_usuario')->limit(10)->get() as $usuario)
                                <tr>
                                    <td>{{ $usuario->id_usuario }}</td>
                                    <td>{{ $usuario->username }}</td>
                                    <td>{{ $usuario->persona->nombre ?? 'N/A' }} {{ $usuario->persona->apellido_paterno ?? '' }} {{ $usuario->persona->apellido_materno ?? '' }}</td>
                                    <td>{{ $usuario->persona->correo_institucional ?? 'N/A' }}</td>
                                    <td>
                                        @php
                                            $rolNombre = $usuario->rol->nombre_rol ?? 'Sin rol';
                                            $badgeClass = match($rolNombre) {
                                                'Administrador' => 'bg-danger',
                                                'Docente' => 'bg-primary',
                                                'Alumno' => 'bg-success',
                                                'Administrativo' => 'bg-info',
                                                default => 'bg-secondary'
                                            };
                                        @endphp
                                        <span class="badge {{ $badgeClass }} px-3 py-2">{{ $rolNombre }}</span>
                                    </td>
                                    <td>
                                        @if($usuario->activo && !$usuario->bloqueado)
                                            <span class="badge bg-success px-3 py-2">Activo</span>
                                        @elseif($usuario->bloqueado)
                                            <span class="badge bg-danger px-3 py-2">Bloqueado</span>
                                        @else
                                            <span class="badge bg-warning px-3 py-2">Inactivo</span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('#usuariosTable').DataTable({
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json'
            },
            pageLength: 5,
            lengthMenu: [[5, 10, 25], [5, 10, 25]],
            info: false,
            searching: true,
            lengthChange: true
        });
    });
</script>
@endpush