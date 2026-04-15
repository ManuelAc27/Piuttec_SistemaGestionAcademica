@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header bg-white">
            <h4 class="mb-0"><i class="fas fa-chalkboard-teacher"></i> Asignación de Docentes</h4>
        </div>
        <div class="card-body">
            <!-- Formulario para nueva asignación -->
            <div class="row mb-4">
                <div class="col-md-12">
                    <div class="card bg-light">
                        <div class="card-body">
                            <h5>Nueva Asignación</h5>
                            <form method="POST" action="{{ route('admin.teacher-assignments.store') }}" class="row g-3">
                                @csrf
                                <div class="col-md-5">
                                    <select name="id_docente" class="form-control" required>
                                        <option value="">Seleccione un docente</option>
                                        @foreach($docentes as $docente)
                                            <option value="{{ $docente->id_docente }}">
                                                {{ $docente->persona->nombre ?? 'N/A' }} {{ $docente->persona->apellido_paterno ?? '' }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-5">
                                    <select name="id_asignatura" class="form-control" required>
                                        <option value="">Seleccione una asignatura</option>
                                        @foreach($asignaturas as $asignatura)
                                            <option value="{{ $asignatura->id_asignatura }}">
                                                {{ $asignatura->nombre_asignatura }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <button type="submit" class="btn btn-primary w-100">
                                        <i class="fas fa-plus"></i> Asignar
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Tabla de asignaciones existentes -->
            <table class="table table-hover datatable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Docente</th>
                        <th>Asignatura</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($asignaciones as $asignacion)
                    <tr>
                        <td>{{ $asignacion->id_docente_asignatura }}</td>
                        <td>{{ $asignacion->docente->persona->nombre ?? 'N/A' }} {{ $asignacion->docente->persona->apellido_paterno ?? '' }}</td>
                        <td>{{ $asignacion->asignatura->nombre_asignatura ?? 'N/A' }}</td>
                        <td>
                            <form action="{{ route('admin.teacher-assignments.destroy', $asignacion->id_docente_asignatura) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar esta asignación?')">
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
@endsection