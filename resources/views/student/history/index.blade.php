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
                            <i class="fas fa-history fa-4x text-white opacity-75"></i>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h2 class="text-white mb-1 fw-bold">
                                Historial Académico
                            </h2>
                            <p class="text-white-50 mb-0 fs-5">Consulta tu historial completo de calificaciones</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Información del Alumno -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h5 class="text-primary mb-3"><i class="fas fa-user-graduate"></i> Datos del Alumno</h5>
                    <div class="row mb-2">
                        <div class="col-4 text-muted">Nombre:</div>
                        <div class="col-8 fw-semibold">{{ $alumno->persona->nombre ?? 'N/A' }} {{ $alumno->persona->apellido_paterno ?? '' }}</div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-4 text-muted">Matrícula:</div>
                        <div class="col-8 fw-semibold">{{ $alumno->matricula ?? 'N/A' }}</div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-4 text-muted">Carrera:</div>
                        <div class="col-8 fw-semibold">{{ $alumno->carrera->nombre_carrera ?? 'N/A' }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h5 class="text-primary mb-3"><i class="fas fa-chart-line"></i> Resumen Académico</h5>
                    <div class="row mb-2">
                        <div class="col-4 text-muted">Promedio General:</div>
                        <div class="col-8 fw-semibold text-success">{{ number_format($calificaciones->avg('evaluacion_final'), 1) ?? 0 }}</div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-4 text-muted">Materias Aprobadas:</div>
                        <div class="col-8 fw-semibold text-success">{{ $calificaciones->where('evaluacion_final', '>=', 70)->count() }}</div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-4 text-muted">Materias Reprobadas:</div>
                        <div class="col-8 fw-semibold text-danger">{{ $calificaciones->where('evaluacion_final', '<', 70)->where('evaluacion_final', '>', 0)->count() }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabla de Historial -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom-0 pt-4">
                    <h5 class="mb-0 text-primary"><i class="fas fa-table"></i> Historial de Calificaciones</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle" id="historyTable">
                            <thead class="table-light">
                                <tr>
                                    <th>Asignatura</th>
                                    <th class="text-center">Parcial 1</th>
                                    <th class="text-center">Parcial 2</th>
                                    <th class="text-center">Parcial 3</th>
                                    <th class="text-center">Calificación Final</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($calificaciones as $cal)
                                <tr>
                                    <td>{{ $cal->docenteAsignatura->asignatura->nombre_asignatura ?? 'N/A' }}</td>
                                    <td class="text-center">
                                        @php
                                            $p1 = $cal->parcial_1;
                                            if($p1 == 10) echo 'AU';
                                            elseif($p1 == 9) echo 'DE';
                                            elseif($p1 == 8) echo 'SA';
                                            elseif($p1 == 7) echo 'NA';
                                            else echo '-';
                                        @endphp
                                    </td>
                                    <td class="text-center">
                                        @php
                                            $p2 = $cal->parcial_2;
                                            if($p2 == 10) echo 'AU';
                                            elseif($p2 == 9) echo 'DE';
                                            elseif($p2 == 8) echo 'SA';
                                            elseif($p2 == 7) echo 'NA';
                                            else echo '-';
                                        @endphp
                                    </td>
                                    <td class="text-center">
                                        @php
                                            $p3 = $cal->parcial_3;
                                            if($p3 == 10) echo 'AU';
                                            elseif($p3 == 9) echo 'DE';
                                            elseif($p3 == 8) echo 'SA';
                                            elseif($p3 == 7) echo 'NA';
                                            else echo '-';
                                        @endphp
                                    </td>
                                    <td class="text-center fw-bold">
                                        @if($cal->evaluacion_final)
                                            <span class="text-success">{{ number_format($cal->evaluacion_final, 1) }}</span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4">
                                        <i class="fas fa-info-circle fa-2x text-muted mb-2"></i>
                                        <p class="text-muted">No hay calificaciones registradas</p>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                            <tfoot class="table-light">
                                <tr>
                                    <th colspan="4" class="text-end">Promedio General:</th>
                                    <th class="text-center fw-bold fs-5">
                                        {{ number_format($calificaciones->avg('evaluacion_final'), 1) ?? 0 }}
                                    </th>
                                </tr>
                            </tfoot>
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
        // Verificar si hay datos antes de inicializar DataTable
        if ($('#historyTable tbody tr').length > 0 && $('#historyTable tbody tr td').length > 1) {
            $('#historyTable').DataTable({
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json'
                },
                pageLength: 10,
                lengthMenu: [[5, 10, 25, 50], [5, 10, 25, 50]],
                ordering: true
            });
        }
    });
</script>
@endpush