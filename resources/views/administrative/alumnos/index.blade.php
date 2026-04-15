{{-- resources/views/administrative/alumnos/index.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="card border-0 shadow-lg">
        <div class="card-header bg-white border-bottom-0 pt-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="mb-0 text-primary"><i class="fas fa-users"></i> Gestión de Alumnos</h4>
                    <p class="text-muted mt-2">Administra grupos, estatus y datos académicos de los alumnos</p>
                </div>
            </div>
        </div>
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- Filtros -->
            <div class="card bg-light mb-4">
                <div class="card-body">
                    <h6 class="mb-3"><i class="fas fa-filter"></i> Filtros</h6>
                    <div class="row g-3">
                        <div class="col-md-3">
                            <select id="filtroEstatus" class="form-select">
                                <option value="">Todos los estatus</option>
                                <option value="Activo">Activo</option>
                                <option value="Inactivo">Inactivo</option>
                                <option value="Suspendido">Suspendido</option>
                                <option value="Egresado">Egresado</option>
                                <option value="Baja">Baja</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select id="filtroCarrera" class="form-select">
                                <option value="">Todas las carreras</option>
                                @foreach($carreras as $carrera)
                                    <option value="{{ $carrera->id_carrera }}">{{ $carrera->nombre_carrera }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <input type="text" id="filtroGrupo" class="form-control" placeholder="Buscar por grupo...">
                        </div>
                        <div class="col-md-3">
                            <button class="btn btn-primary w-100" id="btnFiltrar">
                                <i class="fas fa-search"></i> Filtrar
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Asignación masiva de grupo -->
            <div class="card bg-light mb-4">
                <div class="card-body">
                    <h6 class="mb-3"><i class="fas fa-layer-group"></i> Asignación Masiva de Grupo</h6>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <select id="grupoMasivo" class="form-select">
                                <option value="">Seleccionar grupo</option>
                                <option value="601">601</option>
                                <option value="602">602</option>
                                <option value="603">603</option>
                                <option value="604">604</option>
                                <option value="605">605</option>
                                <option value="701">701</option>
                                <option value="702">702</option>
                                <option value="703">703</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <select id="turnoMasivo" class="form-select">
                                <option value="">Seleccionar turno</option>
                                <option value="Matutino">Matutino</option>
                                <option value="Vespertino">Vespertino</option>
                                <option value="Nocturno">Nocturno</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <button class="btn btn-success w-100" id="aplicarGrupoMasivo" disabled>
                                <i class="fas fa-check-double"></i> Aplicar a seleccionados
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tabla de alumnos -->
            <div class="table-responsive">
                <table class="table table-hover align-middle" id="alumnosTable">
                    <thead class="table-light">
                        <tr>
                            <th><input type="checkbox" id="seleccionarTodos"></th>
                            <th>Matrícula</th>
                            <th>Nombre Completo</th>
                            <th>Carrera</th>
                            <th>Grupo</th>
                            <th>Turno</th>
                            <th>Estatus</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($alumnos as $alumno)
                        <tr>
                            <td><input type="checkbox" class="seleccionar-alumno" data-id="{{ $alumno->id_alumno }}"></td>
                            <td>{{ $alumno->matricula }}</td>
                            <td>{{ $alumno->persona->nombre ?? 'N/A' }} {{ $alumno->persona->apellido_paterno ?? '' }} {{ $alumno->persona->apellido_materno ?? '' }}</td>
                            <td>{{ $alumno->carrera->nombre_carrera ?? 'N/A' }}</td>
                            <td>
                                <input type="text" class="form-control form-control-sm grupo-input" data-id="{{ $alumno->id_alumno }}" value="{{ $alumno->grupo }}" style="width: 80px;">
                            </td>
                            <td>
                                <select class="form-select form-select-sm turno-select" data-id="{{ $alumno->id_alumno }}">
                                    <option value="Matutino" {{ $alumno->turno == 'Matutino' ? 'selected' : '' }}>Matutino</option>
                                    <option value="Vespertino" {{ $alumno->turno == 'Vespertino' ? 'selected' : '' }}>Vespertino</option>
                                    <option value="Nocturno" {{ $alumno->turno == 'Nocturno' ? 'selected' : '' }}>Nocturno</option>
                                </select>
                            </td>
                            <td>
                                <select class="form-select form-select-sm estatus-select" data-id="{{ $alumno->id_alumno }}">
                                    <option value="Activo" {{ $alumno->estatus == 'Activo' ? 'selected' : '' }}>Activo</option>
                                    <option value="Inactivo" {{ $alumno->estatus == 'Inactivo' ? 'selected' : '' }}>Inactivo</option>
                                    <option value="Suspendido" {{ $alumno->estatus == 'Suspendido' ? 'selected' : '' }}>Suspendido</option>
                                    <option value="Egresado" {{ $alumno->estatus == 'Egresado' ? 'selected' : '' }}>Egresado</option>
                                    <option value="Baja" {{ $alumno->estatus == 'Baja' ? 'selected' : '' }}>Baja</option>
                                </select>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-primary guardar-cambios" data-id="{{ $alumno->id_alumno }}">
                                    <i class="fas fa-save"></i>
                                </button>
                                <a href="{{ route('administrative.alumnos.edit', $alumno->id_alumno) }}" class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit"></i>
                                </a>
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
        // DataTable
        var table = $('#alumnosTable').DataTable({
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json'
            },
            pageLength: 10,
            lengthMenu: [[5, 10, 25, 50], [5, 10, 25, 50]]
        });

        // Seleccionar todos
        $('#seleccionarTodos').change(function() {
            $('.seleccionar-alumno').prop('checked', $(this).prop('checked'));
            $('#aplicarGrupoMasivo').prop('disabled', !$(this).prop('checked'));
        });

        $('.seleccionar-alumno').change(function() {
            var seleccionados = $('.seleccionar-alumno:checked').length;
            $('#aplicarGrupoMasivo').prop('disabled', seleccionados === 0);
        });

        // Guardar cambios individuales
        $('.guardar-cambios').click(function() {
            var id = $(this).data('id');
            var fila = $(this).closest('tr');
            var grupo = fila.find('.grupo-input').val();
            var turno = fila.find('.turno-select').val();
            var estatus = fila.find('.estatus-select').val();

            $.ajax({
                url: '{{ route("administrative.alumnos.update", "") }}/' + id,
                method: 'PUT',
                data: {
                    _token: '{{ csrf_token() }}',
                    grupo: grupo,
                    turno: turno,
                    estatus: estatus
                },
                success: function() {
                    Swal.fire({
                        icon: 'success',
                        title: 'Guardado',
                        text: 'Cambios guardados exitosamente',
                        timer: 1500,
                        showConfirmButton: false
                    });
                },
                error: function() {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Hubo un error al guardar'
                    });
                }
            });
        });

        // Aplicar grupo masivo
        $('#aplicarGrupoMasivo').click(function() {
            var alumnos = [];
            $('.seleccionar-alumno:checked').each(function() {
                alumnos.push($(this).data('id'));
            });

            var grupo = $('#grupoMasivo').val();
            var turno = $('#turnoMasivo').val();

            if (!grupo || !turno) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Campos incompletos',
                    text: 'Seleccione grupo y turno'
                });
                return;
            }

            $.ajax({
                url: '{{ route("administrative.alumnos.bulk-group") }}',
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    alumnos: alumnos,
                    grupo: grupo,
                    turno: turno
                },
                success: function() {
                    location.reload();
                },
                error: function() {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Hubo un error al asignar el grupo'
                    });
                }
            });
        });

        // Filtrar
        $('#btnFiltrar').click(function() {
            var estatus = $('#filtroEstatus').val();
            var carrera = $('#filtroCarrera').val();
            var grupo = $('#filtroGrupo').val().toLowerCase();

            table.rows().every(function() {
                var row = this.node();
                var mostrar = true;

                if (estatus) {
                    var rowEstatus = $(row).find('.estatus-select').val();
                    if (rowEstatus !== estatus) mostrar = false;
                }
                if (carrera && mostrar) {
                    var rowCarrera = $(row).find('td:eq(3)').text();
                    if (rowCarrera !== $('#filtroCarrera option:selected').text()) mostrar = false;
                }
                if (grupo && mostrar) {
                    var rowGrupo = $(row).find('.grupo-input').val().toLowerCase();
                    if (!rowGrupo.includes(grupo)) mostrar = false;
                }

                $(row).toggle(mostrar);
            });
        });
    });
</script>
@endpush
@endsection