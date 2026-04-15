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
                            <i class="fas fa-star fa-4x text-white opacity-75"></i>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h2 class="text-white mb-1 fw-bold">
                                Mis Calificaciones
                            </h2>
                            <p class="text-white-50 mb-0 fs-5">Consulta tus calificaciones por materia</p>
                            <div class="mt-2">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabla de Calificaciones -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom-0 pt-4">
                    <h5 class="mb-0 text-primary"><i class="fas fa-table"></i> Calificaciones por Asignatura</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle" id="gradesTable">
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
                                            if($p1 == 10) echo '<span class="badge bg-success px-3 py-2">AU</span>';
                                            elseif($p1 == 9) echo '<span class="badge bg-info px-3 py-2">DE</span>';
                                            elseif($p1 == 8) echo '<span class="badge bg-primary px-3 py-2">SA</span>';
                                            elseif($p1 == 7) echo '<span class="badge bg-warning px-3 py-2">NA</span>';
                                            else echo '<span class="badge bg-secondary px-3 py-2">-</span>';
                                        @endphp
                                    </td>
                                    <td class="text-center">
                                        @php
                                            $p2 = $cal->parcial_2;
                                            if($p2 == 10) echo '<span class="badge bg-success px-3 py-2">AU</span>';
                                            elseif($p2 == 9) echo '<span class="badge bg-info px-3 py-2">DE</span>';
                                            elseif($p2 == 8) echo '<span class="badge bg-primary px-3 py-2">SA</span>';
                                            elseif($p2 == 7) echo '<span class="badge bg-warning px-3 py-2">NA</span>';
                                            else echo '<span class="badge bg-secondary px-3 py-2">-</span>';
                                        @endphp
                                    </td>
                                    <td class="text-center">
                                        @php
                                            $p3 = $cal->parcial_3;
                                            if($p3 == 10) echo '<span class="badge bg-success px-3 py-2">AU</span>';
                                            elseif($p3 == 9) echo '<span class="badge bg-info px-3 py-2">DE</span>';
                                            elseif($p3 == 8) echo '<span class="badge bg-primary px-3 py-2">SA</span>';
                                            elseif($p3 == 7) echo '<span class="badge bg-warning px-3 py-2">NA</span>';
                                            else echo '<span class="badge bg-secondary px-3 py-2">-</span>';
                                        @endphp
                                    </td>
                                    <td class="text-center fw-bold">
                                        @if($cal->evaluacion_final)
                                            <span class="text-success fs-5">{{ number_format($cal->evaluacion_final, 1) }}</span>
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
                                    <th class="text-center fw-bold fs-4">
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

    <!-- Botón para regresar -->
    <div class="row mt-4">
        <div class="col-12 text-end">
            <a href="{{ route('dashboard') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i> Volver al Dashboard
            </a>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        // Verificar si hay datos antes de inicializar DataTable
        if ($('#gradesTable tbody tr').length > 0 && $('#gradesTable tbody tr td').length > 1) {
            $('#gradesTable').DataTable({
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