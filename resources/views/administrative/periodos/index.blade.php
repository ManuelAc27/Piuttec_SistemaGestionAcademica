@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="card border-0 shadow-lg">
        <div class="card-header bg-white border-bottom-0 pt-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="mb-0 text-primary"><i class="fas fa-calendar-alt"></i> Gestión de Periodos</h4>
                    <p class="text-muted mt-2">Administra los periodos académicos</p>
                </div>
                <a href="{{ route('administrative.periodos.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Nuevo Periodo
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

            <div class="table-responsive">
                <table class="table table-hover align-middle" id="periodosTable">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Fecha Inicio</th>
                            <th>Fecha Fin</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($periodos as $periodo)
                        <tr>
                            <td>{{ $periodo->id_periodo }}</td>
                            <td>{{ $periodo->nombre }}</td>
                            <td>{{ \Carbon\Carbon::parse($periodo->fecha_inicio)->format('d/m/Y') }}</td>
                            <td>{{ \Carbon\Carbon::parse($periodo->fecha_fin)->format('d/m/Y') }}</td>
                            <td>
                                @if($periodo->activo)
                                    <span class="badge bg-success px-3 py-2">Activo</span>
                                @else
                                    <span class="badge bg-secondary px-3 py-2">Inactivo</span>
                                @endif
                             </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('administrative.periodos.edit', $periodo->id_periodo) }}" class="btn btn-sm btn-warning" title="Editar">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    @if(!$periodo->activo)
                                        <button type="button" class="btn btn-sm btn-success" onclick="setActive({{ $periodo->id_periodo }})" title="Activar">
                                            <i class="fas fa-check-circle"></i>
                                        </button>
                                    @endif
                                    <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete({{ $periodo->id_periodo }}, '{{ $periodo->nombre }}')" title="Eliminar">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                                <form id="delete-form-{{ $periodo->id_periodo }}" action="{{ route('administrative.periodos.destroy', $periodo->id_periodo) }}" method="POST" style="display: none;">
                                    @csrf
                                    @method('DELETE')
                                </form>
                                <form id="active-form-{{ $periodo->id_periodo }}" action="{{ route('administrative.periodos.set-active', $periodo->id_periodo) }}" method="POST" style="display: none;">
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
        $('#periodosTable').DataTable({
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json'
            },
            pageLength: 10,
            lengthMenu: [[5, 10, 25, 50], [5, 10, 25, 50]]
        });
    });

    function confirmDelete(id, nombre) {
        Swal.fire({
            title: '¿Eliminar periodo?',
            html: `¿Estás seguro de eliminar el periodo <strong>${nombre}</strong>?`,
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

    function setActive(id) {
        Swal.fire({
            title: '¿Activar periodo?',
            text: 'Este periodo se activará y los demás se desactivarán',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#28a745',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Sí, activar',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById(`active-form-${id}`).submit();
            }
        });
    }
</script>
@endpush
@endsection