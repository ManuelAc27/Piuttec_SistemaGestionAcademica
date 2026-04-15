@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="card border-0 shadow-lg">
        <div class="card-header bg-white border-bottom-0 pt-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="mb-0 text-primary"><i class="fas fa-graduation-cap"></i> Gestión de Carreras</h4>
                    <p class="text-muted mt-2">Administra las carreras del sistema</p>
                </div>
                <a href="{{ route('administrative.carreras.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Nueva Carrera
                </a>
            </div>
        </div>
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="table-responsive">
                <table class="table table-hover align-middle" id="carrerasTable">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Nivel</th>
                            <th>Duración</th>
                            <th>División</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($carreras as $carrera)
                        <tr>
                            <td>{{ $carrera->id_carrera }}</td>
                            <td>{{ $carrera->nombre_carrera }}</td>
                            <td>{{ $carrera->nivel }}</td>
                            <td>{{ $carrera->duracion_cuatrimestres }} cuatrimestres</td>
                            <td>{{ $carrera->division }}</td>
                            <td>
                                @if($carrera->activa)
                                    <span class="badge bg-success px-3 py-2">Activa</span>
                                @else
                                    <span class="badge bg-danger px-3 py-2">Inactiva</span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('administrative.carreras.edit', $carrera->id_carrera) }}" class="btn btn-sm btn-warning" title="Editar">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <button type="button" class="btn btn-sm btn-success" onclick="toggleStatus({{ $carrera->id_carrera }})" title="Cambiar Estado">
                                        <i class="fas fa-power-off"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete({{ $carrera->id_carrera }}, '{{ $carrera->nombre_carrera }}')" title="Eliminar">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                                <form id="delete-form-{{ $carrera->id_carrera }}" action="{{ route('administrative.carreras.destroy', $carrera->id_carrera) }}" method="POST" style="display: none;">
                                    @csrf
                                    @method('DELETE')
                                </form>
                                <form id="toggle-status-{{ $carrera->id_carrera }}" action="{{ route('administrative.carreras.toggle-status', $carrera->id_carrera) }}" method="POST" style="display: none;">
                                    @csrf
                                    @method('PATCH')
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    $(document).ready(function() {
        $('#carrerasTable').DataTable({
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json'
            },
            pageLength: 10,
            lengthMenu: [[5, 10, 25, 50], [5, 10, 25, 50]]
        });
    });

    function confirmDelete(id, nombre) {
        Swal.fire({
            title: '¿Eliminar carrera?',
            html: `¿Estás seguro de eliminar la carrera <strong>${nombre}</strong>?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Sí, eliminar',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById(`delete-form-${id}`).submit();
            }
        });
    }

    function toggleStatus(id) {
        Swal.fire({
            title: '¿Cambiar estado?',
            text: '¿Deseas cambiar el estado de esta carrera?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#28a745',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Sí, cambiar',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById(`toggle-status-${id}`).submit();
            }
        });
    }
</script>
@endpush
@endsection