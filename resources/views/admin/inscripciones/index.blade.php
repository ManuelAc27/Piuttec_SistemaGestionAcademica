@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="card border-0 shadow-lg">
        <div class="card-header bg-white border-bottom-0 pt-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="mb-0 text-primary"><i class="fas fa-user-graduate"></i> Inscripción de Alumnos</h4>
                    <p class="text-muted mt-2">Inscribe alumnos a las materias asignadas a docentes</p>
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

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- Formulario de inscripción -->
            <div class="card bg-light mb-4">
                <div class="card-body">
                    <h5 class="card-title"><i class="fas fa-plus-circle"></i> Nueva Inscripción</h5>
                    <form method="POST" action="{{ route('admin.inscripciones.store') }}" class="row g-3">
                        @csrf
                        <div class="col-md-4">
                            <label class="form-label">Seleccionar Alumno</label>
                            <select name="id_alumno" class="form-select" required>
                                <option value="">-- Seleccione un alumno --</option>
                                @foreach($alumnos as $alumno)
                                    <option value="{{ $alumno->id_alumno }}">
                                        {{ $alumno->persona->nombre ?? 'N/A' }} {{ $alumno->persona->apellido_paterno ?? '' }} - Mat: {{ $alumno->matricula }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Seleccionar Materia (Docente)</label>
                            <select name="id_docente_asignatura" class="form-select" required>
                                <option value="">-- Seleccione una materia --</option>
                                @foreach($materias as $materia)
                                    <option value="{{ $materia->id_docente_asignatura }}">
                                        {{ $materia->asignatura->nombre_asignatura ?? 'N/A' }} - Docente: {{ $materia->docente->persona->nombre ?? 'N/A' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Periodo</label>
                            <input type="text" name="periodo" class="form-control" placeholder="Ej: 2024-1" value="2024-1" required>
                        </div>
                        <div class="col-md-1 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-save"></i> Inscribir
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Tabla de inscripciones existentes -->
            <div class="table-responsive">
                <table class="table table-hover align-middle" id="inscripcionesTable">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Alumno</th>
                            <th>Matrícula</th>
                            <th>Materia</th>
                            <th>Docente</th>
                            <th>Periodo</th>
                            <th>Fecha Inscripción</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($inscripciones as $inscripcion)
                        <tr>
                            <td>{{ $inscripcion->id_inscripcion }}</td>
                            <td>{{ $inscripcion->alumno->persona->nombre ?? 'N/A' }} {{ $inscripcion->alumno->persona->apellido_paterno ?? '' }}</td>
                            <td>{{ $inscripcion->alumno->matricula ?? 'N/A' }}</td>
                            <td>{{ $inscripcion->docenteAsignatura->asignatura->nombre_asignatura ?? 'N/A' }}</td>
                            <td>{{ $inscripcion->docenteAsignatura->docente->persona->nombre ?? 'N/A' }}</td>
                            <td>{{ $inscripcion->periodo }}</td>
                            <td>{{ $inscripcion->fecha_inscripcion }}</td>
                            <td>
                                <form action="{{ route('admin.inscripciones.destroy', $inscripcion->id_inscripcion) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar esta inscripción?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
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
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('#inscripcionesTable').DataTable({
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json'
            },
            pageLength: 10,
            lengthMenu: [[5, 10, 25, 50], [5, 10, 25, 50]]
        });
    });
</script>
@endpush