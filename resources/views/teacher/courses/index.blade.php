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
                            <p class="text-white-50 mb-0 fs-5">Mis Cursos Asignados</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if($asignaciones->isEmpty())
        <div class="row">
            <div class="col-12">
                <div class="card border-0 shadow-lg">
                    <div class="card-body text-center py-5">
                        <i class="fas fa-book fa-4x text-muted mb-3"></i>
                        <h4 class="text-muted">No tienes cursos asignados</h4>
                        <p class="text-muted">Contacta al administrador para que te asigne materias</p>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="row">
            @foreach($asignaciones as $asignacion)
            <div class="col-md-4 mb-4">
                <div class="card border-0 shadow-lg h-100">
                    <div class="card-body text-center">
                        <div class="rounded-circle bg-primary bg-opacity-10 d-inline-flex p-3 mb-3">
                            <i class="fas fa-book fa-3x text-primary"></i>
                        </div>
                        <h4 class="fw-bold">{{ $asignacion->asignatura->nombre_asignatura }}</h4>
                        <p class="text-muted">ID: {{ $asignacion->id_docente_asignatura }}</p>
                        <hr>
                        <div class="text-start">
                            <p><i class="fas fa-chalkboard-user me-2 text-primary"></i> <strong>Docente:</strong> {{ Auth::user()->persona->nombre ?? 'Tú' }}</p>
                            <p><i class="fas fa-star me-2 text-warning"></i> <strong>Créditos:</strong> {{ $asignacion->asignatura->creditos }}</p>
                        </div>
                        <a href="{{ route('teacher.grades') }}" class="btn btn-primary mt-3 w-100">
                            <i class="fas fa-edit"></i> Registrar Calificaciones
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    @endif
</div>
@endsection