@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <!-- Welcome Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-lg" style="background: linear-gradient(135deg, #4cc9f0, #4361ee);">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <i class="fas fa-chalkboard-teacher fa-4x text-white opacity-75"></i>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h2 class="text-white mb-1 fw-bold">
                                ¡Bienvenido, {{ Auth::user()->persona->nombre ?? Auth::user()->username }}!
                            </h2>
                            <p class="text-white-50 mb-0 fs-5">Registro de Calificaciones</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if(empty($datosAsignaciones) || count($datosAsignaciones) == 0)
        <div class="row">
            <div class="col-12">
                <div class="card border-0 shadow-lg">
                    <div class="card-body text-center py-5">
                        <i class="fas fa-book fa-4x text-muted mb-3"></i>
                        <h4 class="text-muted">No tienes asignaturas asignadas</h4>
                        <p class="text-muted">Contacta al administrador para que te asigne materias</p>
                    </div>
                </div>
            </div>
        </div>
    @else
        @foreach($datosAsignaciones as $asignacion)
        <div class="row mb-4">
            <div class="col-12">
                <div class="card border-0 shadow-lg">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">
                            <i class="fas fa-book me-2"></i> {{ $asignacion->asignatura->nombre_asignatura }}
                        </h5>
                        <small>Total de alumnos inscritos: {{ count($asignacion->calificaciones_list ?? []) }}</small>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Matrícula</th>
                                        <th>Nombre del Alumno</th>
                                        <th class="text-center">Parcial 1</th>
                                        <th class="text-center">Parcial 2</th>
                                        <th class="text-center">Parcial 3</th>
                                        <th class="text-center">Calificación Final</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($asignacion->calificaciones_list ?? [] as $index => $cal)
                                    <tr>
                                        <td class="text-center">{{ $index + 1 }}</td>
                                        <td>{{ $cal->alumno->matricula ?? 'N/A' }}</td>
                                        <td>{{ $cal->alumno->persona->nombre ?? 'N/A' }} {{ $cal->alumno->persona->apellido_paterno ?? '' }}</td>
                                        <td class="text-center">
                                            <select class="form-select form-select-sm calificacion-cualitativa" 
                                                    data-id="{{ $cal->id_calificacion }}" data-parcial="1">
                                                <option value="">-- Seleccionar --</option>
                                                <option value="7" {{ $cal->parcial_1 == 7 ? 'selected' : '' }}>NA</option>
                                                <option value="8" {{ $cal->parcial_1 == 8 ? 'selected' : '' }}>SA</option>
                                                <option value="9" {{ $cal->parcial_1 == 9 ? 'selected' : '' }}>DE</option>
                                                <option value="10" {{ $cal->parcial_1 == 10 ? 'selected' : '' }}>AU</option>
                                            </select>
                                        </td>
                                        <td class="text-center">
                                            <select class="form-select form-select-sm calificacion-cualitativa" 
                                                    data-id="{{ $cal->id_calificacion }}" data-parcial="2">
                                                <option value="">-- Seleccionar --</option>
                                                <option value="7" {{ $cal->parcial_2 == 7 ? 'selected' : '' }}>NA</option>
                                                <option value="8" {{ $cal->parcial_2 == 8 ? 'selected' : '' }}>SA</option>
                                                <option value="9" {{ $cal->parcial_2 == 9 ? 'selected' : '' }}>DE</option>
                                                <option value="10" {{ $cal->parcial_2 == 10 ? 'selected' : '' }}>AU</option>
                                            </select>
                                        </td>
                                        <td class="text-center">
                                            <select class="form-select form-select-sm calificacion-cualitativa" 
                                                    data-id="{{ $cal->id_calificacion }}" data-parcial="3">
                                                <option value="">-- Seleccionar --</option>
                                                <option value="7" {{ $cal->parcial_3 == 7 ? 'selected' : '' }}>NA</option>
                                                <option value="8" {{ $cal->parcial_3 == 8 ? 'selected' : '' }}>SA</option>
                                                <option value="9" {{ $cal->parcial_3 == 9 ? 'selected' : '' }}>DE</option>
                                                <option value="10" {{ $cal->parcial_3 == 10 ? 'selected' : '' }}>AU</option>
                                            </select>
                                        </td>
                                        <td class="final text-center fw-bold fs-5">
                                            {{ $cal->evaluacion_final ?? '-' }}
                                        </td>
                                    </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center py-4">
                                                <i class="fas fa-users fa-2x text-muted mb-2"></i>
                                                <p class="text-muted">No hay alumnos inscritos en esta materia</p>
                                                <small class="text-muted">Contacta al administrador para inscribir alumnos</small>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        @if(!empty($asignacion->calificaciones_list))
                        <div class="text-end mt-3">
                            <button class="btn btn-success btn-lg px-5 guardar-calificaciones" 
                                    data-asignacion="{{ $asignacion->id_docente_asignatura }}">
                                <i class="fas fa-save"></i> Guardar Calificaciones
                            </button>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    @endif
</div>

@push('scripts')
<script>
    $(document).ready(function() {
        // Cuando cambia una calificación
        $('.calificacion-cualitativa').on('change', function() {
            calcularFinalFila($(this));
        });
        
        function calcularFinalFila(select) {
            var fila = select.closest('tr');
            var idCalificacion = select.data('id');
            var p1 = 0, p2 = 0, p3 = 0;
            
            p1 = parseFloat(fila.find(`.calificacion-cualitativa[data-id="${idCalificacion}"][data-parcial="1"]`).val()) || 0;
            p2 = parseFloat(fila.find(`.calificacion-cualitativa[data-id="${idCalificacion}"][data-parcial="2"]`).val()) || 0;
            p3 = parseFloat(fila.find(`.calificacion-cualitativa[data-id="${idCalificacion}"][data-parcial="3"]`).val()) || 0;
            
            var final = (p1 * 0.3) + (p2 * 0.3) + (p3 * 0.4);
            final = Math.round(final * 10) / 10;
            
            fila.find('.final').text(final > 0 ? final.toFixed(1) : '-');
        }
        
        // Guardar calificaciones
        $('.guardar-calificaciones').click(function() {
            var boton = $(this);
            var card = boton.closest('.card');
            var calificaciones = [];
            
            card.find('tbody tr').each(function() {
                var fila = $(this);
                var id = fila.find('.calificacion-cualitativa').first().data('id');
                if (id) {
                    var p1Val = fila.find(`.calificacion-cualitativa[data-id="${id}"][data-parcial="1"]`).val();
                    var p2Val = fila.find(`.calificacion-cualitativa[data-id="${id}"][data-parcial="2"]`).val();
                    var p3Val = fila.find(`.calificacion-cualitativa[data-id="${id}"][data-parcial="3"]`).val();
                    
                    calificaciones.push({
                        id: id,
                        parcial_1: p1Val || null,
                        parcial_2: p2Val || null,
                        parcial_3: p3Val || null
                    });
                }
            });
            
            if (calificaciones.length === 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Sin calificaciones',
                    text: 'No hay calificaciones para guardar'
                });
                return;
            }
            
            Swal.fire({
                title: '¿Guardar calificaciones?',
                text: '¿Estás seguro de guardar todas las calificaciones?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#28a745',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Sí, guardar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '{{ route("teacher.grades.store") }}',
                        method: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            calificaciones: calificaciones
                        },
                        success: function(response) {
                            Swal.fire({
                                icon: 'success',
                                title: '¡Guardado!',
                                text: 'Las calificaciones han sido guardadas',
                                timer: 2000,
                                showConfirmButton: false
                            });
                        },
                        error: function() {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'Hubo un error al guardar las calificaciones'
                            });
                        }
                    });
                }
            });
        });
    });
</script>
@endpush
@endsection