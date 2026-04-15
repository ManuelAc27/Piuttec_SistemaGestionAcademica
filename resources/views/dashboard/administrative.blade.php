@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <!-- Welcome Section - Mejorado con fondo azul como Admin -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-lg" style="background: linear-gradient(135deg, #4361ee, #3f37c9);">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <i class="fas fa-clipboard-list fa-4x text-white opacity-75"></i>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h2 class="text-white mb-1 fw-bold">
                                ¡Bienvenido, {{ Auth::user()->persona->nombre ?? Auth::user()->username }}!
                            </h2>
                            <p class="text-white-50 mb-0 fs-5">Panel Administrativo - Gestión Académica</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Stats Cards con datos reales -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm stats-card">
                <div class="card-body text-center">
                    <div class="rounded-circle bg-primary bg-opacity-10 d-inline-flex p-3 mb-3">
                        <i class="fas fa-users fa-3x text-primary"></i>
                    </div>
                    <h2 class="fw-bold mb-0">{{ $totalAlumnos ?? 0 }}</h2>
                    <p class="text-muted mb-0">Total Alumnos</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm stats-card">
                <div class="card-body text-center">
                    <div class="rounded-circle bg-success bg-opacity-10 d-inline-flex p-3 mb-3">
                        <i class="fas fa-user-check fa-3x text-success"></i>
                    </div>
                    <h2 class="fw-bold mb-0">{{ $alumnosActivos ?? 0 }}</h2>
                    <p class="text-muted mb-0">Alumnos Activos</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm stats-card">
                <div class="card-body text-center">
                    <div class="rounded-circle bg-danger bg-opacity-10 d-inline-flex p-3 mb-3">
                        <i class="fas fa-user-slash fa-3x text-danger"></i>
                    </div>
                    <h2 class="fw-bold mb-0">{{ $alumnosInactivos ?? 0 }}</h2>
                    <p class="text-muted mb-0">Alumnos Inactivos</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm stats-card">
                <div class="card-body text-center">
                    <div class="rounded-circle bg-info bg-opacity-10 d-inline-flex p-3 mb-3">
                        <i class="fas fa-chalkboard-teacher fa-3x text-info"></i>
                    </div>
                    <h2 class="fw-bold mb-0">{{ $totalDocentes ?? 0 }}</h2>
                    <p class="text-muted mb-0">Docentes</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Gestión de Estatus de Alumnos -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-lg">
                <div class="card-header bg-white border-bottom-0 pt-4">
                    <h5 class="mb-0 text-primary"><i class="fas fa-exchange-alt"></i> Cambiar Estatus de Alumnos</h5>
                    <p class="text-muted mt-1">Selecciona alumnos y cambia su estatus académico</p>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <input type="text" class="form-control" id="buscarAlumno" placeholder="🔍 Buscar por nombre o matrícula...">
                        </div>
                        <div class="col-md-3">
                            <select class="form-select" id="filtroEstatus">
                                <option value="">Todos los estatus</option>
                                <option value="Activo">Activo</option>
                                <option value="Inactivo">Inactivo</option>
                                <option value="Suspendido">Suspendido</option>
                                <option value="Egresado">Egresado</option>
                                <option value="Baja">Baja</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button class="btn btn-primary w-100" id="btnBuscar">
                                <i class="fas fa-search"></i> Buscar
                            </button>
                        </div>
                        <div class="col-md-3">
                            <button class="btn btn-success w-100" id="aplicarCambios">
                                <i class="fas fa-check-double"></i> Aplicar a seleccionados
                            </button>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle" id="tablaAlumnos">
                            <thead class="table-primary">
                                <tr>
                                    <th class="text-center" style="width: 40px;"><input type="checkbox" id="seleccionarTodos"></th>
                                    <th>Matrícula</th>
                                    <th>Nombre Completo</th>
                                    <th>Carrera</th>
                                    <th>Grupo</th>
                                    <th>Turno</th>
                                    <th>Estatus Actual</th>
                                    <th>Nuevo Estatus</th>
                                    <th class="text-center">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($alumnos ?? [] as $alumno)
                                <tr>
                                    <td class="text-center"><input type="checkbox" class="seleccionar" data-id="{{ $alumno->id_alumno }}"></td>
                                    <td>{{ $alumno->matricula ?? 'N/A' }}</td>
                                    <td>{{ $alumno->persona->nombre ?? 'N/A' }} {{ $alumno->persona->apellido_paterno ?? '' }} {{ $alumno->persona->apellido_materno ?? '' }}</td>
                                    <td>{{ $alumno->carrera->nombre_carrera ?? 'Sin carrera' }}</td>
                                    <td>{{ $alumno->grupo ?? 'Sin grupo' }}</td>
                                    <td>{{ $alumno->turno ?? 'Sin turno' }}</td>
                                    <td>
                                        @php
                                            $estatus = $alumno->estatus ?? 'Activo';
                                            $badgeClass = match($estatus) {
                                                'Activo' => 'bg-success',
                                                'Inactivo' => 'bg-secondary',
                                                'Suspendido' => 'bg-warning',
                                                'Egresado' => 'bg-info',
                                                'Baja' => 'bg-danger',
                                                default => 'bg-secondary'
                                            };
                                        @endphp
                                        <span class="badge {{ $badgeClass }} px-3 py-2">{{ $estatus }}</span>
                                    </td>
                                    <td>
                                        <select class="form-select form-select-sm nuevo-estatus" data-id="{{ $alumno->id_alumno }}">
                                            <option value="Activo" {{ $alumno->estatus == 'Activo' ? 'selected' : '' }}>Activo</option>
                                            <option value="Inactivo" {{ $alumno->estatus == 'Inactivo' ? 'selected' : '' }}>Inactivo</option>
                                            <option value="Suspendido" {{ $alumno->estatus == 'Suspendido' ? 'selected' : '' }}>Suspendido</option>
                                            <option value="Egresado" {{ $alumno->estatus == 'Egresado' ? 'selected' : '' }}>Egresado</option>
                                            <option value="Baja" {{ $alumno->estatus == 'Baja' ? 'selected' : '' }}>Baja</option>
                                        </select>
                                    </td>
                                    <td class="text-center">
                                        <button class="btn btn-sm btn-primary cambiar-individual" data-id="{{ $alumno->id_alumno }}" data-nombre="{{ $alumno->persona->nombre ?? 'N/A' }}">
                                            <i class="fas fa-save"></i>
                                        </button>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="9" class="text-center py-4">
                                        <i class="fas fa-users fa-3x text-muted mb-2"></i>
                                        <p class="text-muted">No hay alumnos registrados</p>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Academic Management Cards -->
    <div class="row">
        <div class="col-md-4 mb-3">
            <div class="card border-0 shadow-sm card-hover">
                <div class="card-body text-center py-4">
                    <div class="rounded-circle bg-primary bg-opacity-10 d-inline-flex p-3 mb-3">
                        <i class="fas fa-graduation-cap fa-3x text-primary"></i>
                    </div>
                    <h5 class="fw-bold">Gestión de Carreras</h5>
                    <p class="text-muted">Administra las carreras y planes de estudio</p>
                    <a href="{{ route('administrative.carreras.index') }}" class="btn btn-outline-primary">
                        <i class="fas fa-edit"></i> Gestionar
                    </a>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card border-0 shadow-sm card-hover">
                <div class="card-body text-center py-4">
                    <div class="rounded-circle bg-success bg-opacity-10 d-inline-flex p-3 mb-3">
                        <i class="fas fa-book fa-3x text-success"></i>
                    </div>
                    <h5 class="fw-bold">Gestión de Asignaturas</h5>
                    <p class="text-muted">Administra las asignaturas y contenidos</p>
                    <a href="{{ route('admin.asignaturas.index') }}" class="btn btn-outline-success">
                        <i class="fas fa-edit"></i> Gestionar
                    </a>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card border-0 shadow-sm card-hover">
                <div class="card-body text-center py-4">
                    <div class="rounded-circle bg-warning bg-opacity-10 d-inline-flex p-3 mb-3">
                        <i class="fas fa-calendar-alt fa-3x text-warning"></i>
                    </div>
                    <h5 class="fw-bold">Gestión de Periodos</h5>
                    <p class="text-muted">Administra los periodos académicos</p>
                    <a href="{{ route('administrative.periodos.index') }}" class="btn btn-outline-warning">
                        <i class="fas fa-edit"></i> Gestionar
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    $(document).ready(function() {
        // Inicializar DataTable
        var table = $('#tablaAlumnos').DataTable({
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json'
            },
            pageLength: 10,
            lengthMenu: [[5, 10, 25, 50], [5, 10, 25, 50]],
            columnDefs: [
                { orderable: false, targets: [0, 7, 8] }
            ]
        });

        // Seleccionar todos
        $('#seleccionarTodos').change(function() {
            $('.seleccionar').prop('checked', $(this).prop('checked'));
        });

        // Cambiar estatus individual con AJAX
// Cambiar estatus individual con AJAX
$('.cambiar-individual').click(function() {
    var boton = $(this);
    var id = boton.data('id');
    var nombre = boton.data('nombre');
    var fila = boton.closest('tr');
    var nuevoEstatus = fila.find('.nuevo-estatus').val();
    
    // ✅ CORREGIR LA URL - Construir correctamente
    var url = '{{ route("administrative.alumnos.update-status", ":id") }}';
    url = url.replace(':id', id);
    
    Swal.fire({
        title: '¿Cambiar estatus?',
        html: `¿Deseas cambiar el estatus de <strong>${nombre}</strong> a <strong>${nuevoEstatus}</strong>?`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#28a745',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Sí, cambiar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: url,  // ✅ Usar la URL corregida
                method: 'PATCH',
                data: {
                    _token: '{{ csrf_token() }}',
                    estatus: nuevoEstatus
                },
                success: function(response) {
                    // Actualizar el badge del estatus actual
                    var badge = fila.find('td:eq(6) .badge');
                    badge.removeClass('bg-success bg-secondary bg-warning bg-info bg-danger');
                    
                    if(nuevoEstatus === 'Activo') {
                        badge.addClass('bg-success').text('Activo');
                    } else if(nuevoEstatus === 'Inactivo') {
                        badge.addClass('bg-secondary').text('Inactivo');
                    } else if(nuevoEstatus === 'Suspendido') {
                        badge.addClass('bg-warning').text('Suspendido');
                    } else if(nuevoEstatus === 'Egresado') {
                        badge.addClass('bg-info').text('Egresado');
                    } else if(nuevoEstatus === 'Baja') {
                        badge.addClass('bg-danger').text('Baja');
                    }
                    
                    // Actualizar el select del nuevo estatus para reflejar el cambio
                    fila.find('.nuevo-estatus').val(nuevoEstatus);
                    
                    Swal.fire({
                        icon: 'success',
                        title: '¡Actualizado!',
                        text: `El estatus de ${nombre} ha sido actualizado a ${nuevoEstatus}`,
                        timer: 2000,
                        showConfirmButton: false
                    });
                },
                error: function(xhr) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: xhr.responseJSON?.message || 'Hubo un error al actualizar el estatus'
                    });
                }
            });
        }
    });
});
        // Aplicar cambios múltiples
        $('#aplicarCambios').click(function() {
            var seleccionados = $('.seleccionar:checked');
            var nuevoEstatusGeneral = $('#filtroEstatusMasivo').val() || 'Activo';
            
            if(seleccionados.length === 0) {
                Swal.fire('Error', 'No hay alumnos seleccionados', 'error');
                return;
            }
            
            Swal.fire({
                title: 'Cambio masivo',
                html: `¿Deseas cambiar el estatus de <strong>${seleccionados.length} alumnos</strong>?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#28a745',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Sí, aplicar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    var ids = [];
                    seleccionados.each(function() {
                        ids.push($(this).data('id'));
                    });
                    
                    $.ajax({
                        url: '{{ route("administrative.alumnos.bulk-status") }}',
                        method: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            ids: ids,
                            estatus: nuevoEstatusGeneral
                        },
                        success: function() {
                            location.reload();
                        },
                        error: function() {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'Hubo un error al actualizar los estatus'
                            });
                        }
                    });
                }
            });
        });

        // Buscar alumno
        $('#btnBuscar').click(function() {
            var busqueda = $('#buscarAlumno').val().toLowerCase();
            var filtro = $('#filtroEstatus').val();
            
            table.rows().every(function() {
                var row = this.node();
                var texto = $(row).text().toLowerCase();
                var estatus = $(row).find('td:eq(6) .badge').text();
                var mostrar = true;
                
                if(busqueda && !texto.includes(busqueda)) {
                    mostrar = false;
                }
                if(filtro && estatus !== filtro) {
                    mostrar = false;
                }
                
                $(row).toggle(mostrar);
            });
        });
    });
</script>
@endpush
@endsection