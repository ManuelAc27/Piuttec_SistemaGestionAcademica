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
                            <p class="text-white-50 mb-0 fs-5">Panel Docente - Sistema de Gestión Académica</p>
                            <div class="mt-2">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm stats-card">
                <div class="card-body text-center">
                    <div class="rounded-circle bg-primary bg-opacity-10 d-inline-flex p-3 mb-3">
                        <i class="fas fa-book fa-3x text-primary"></i>
                    </div>
                    <h2 class="fw-bold mb-0">{{ $totalCursos ?? 0 }}</h2>
                    <p class="text-muted mb-0">Mis Cursos</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm stats-card">
                <div class="card-body text-center">
                    <div class="rounded-circle bg-success bg-opacity-10 d-inline-flex p-3 mb-3">
                        <i class="fas fa-users fa-3x text-success"></i>
                    </div>
                    <h2 class="fw-bold mb-0">{{ $totalAlumnos ?? 0 }}</h2>
                    <p class="text-muted mb-0">Total Alumnos</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm stats-card">
                <div class="card-body text-center">
                    <div class="rounded-circle bg-warning bg-opacity-10 d-inline-flex p-3 mb-3">
                        <i class="fas fa-edit fa-3x text-warning"></i>
                    </div>
                    <h2 class="fw-bold mb-0">{{ $calificacionesRegistradas ?? 0 }}</h2>
                    <p class="text-muted mb-0">Calificaciones Registradas</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm stats-card">
                <div class="card-body text-center">
                    <div class="rounded-circle bg-info bg-opacity-10 d-inline-flex p-3 mb-3">
                        <i class="fas fa-chart-line fa-3x text-info"></i>
                    </div>
                    <h2 class="fw-bold mb-0">{{ $promedioGeneral ?? 0 }}</h2>
                    <p class="text-muted mb-0">Promedio General</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Quick Actions -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom-0 pt-4">
                    <h5 class="mb-0 text-primary"><i class="fas fa-rocket"></i> Acciones Rápidas</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <a href="{{ route('teacher.grades') }}" class="btn btn-primary w-100 py-3">
                                <i class="fas fa-edit me-2"></i> Registrar Calificaciones
                            </a>
                        </div>
                        <div class="col-md-6">
                            <a href="{{ route('teacher.courses') }}" class="btn btn-success w-100 py-3">
                                <i class="fas fa-book me-2"></i> Mis Cursos
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Mis Cursos Recientes -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom-0 pt-4">
                    <h5 class="mb-0 text-primary"><i class="fas fa-book"></i> Mis Cursos Recientes</h5>
                </div>
                <div class="card-body">
                    @if(isset($cursosRecientes) && $cursosRecientes->count() > 0)
                        <div class="row">
                            @foreach($cursosRecientes as $curso)
                            <div class="col-md-4 mb-3">
                                <div class="card border-0 shadow-sm h-100">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center mb-3">
                                            <div class="rounded-circle bg-primary bg-opacity-10 p-2 me-3">
                                                <i class="fas fa-book-open text-primary"></i>
                                            </div>
                                            <div>
                                                <h6 class="mb-0 fw-bold">{{ $curso->asignatura->nombre_asignatura }}</h6>
                                                <small class="text-muted">ID: {{ $curso->id_docente_asignatura }}</small>
                                            </div>
                                        </div>
                                        <div class="progress mb-2" style="height: 5px;">
                                            @php
                                                $calificadas = $curso->calificaciones->where('evaluacion_final', '>', 0)->count();
                                                $total = $curso->calificaciones->count();
                                                $porcentaje = $total > 0 ? ($calificadas / $total) * 100 : 0;
                                            @endphp
                                            <div class="progress-bar bg-success" style="width: {{ $porcentaje }}%"></div>
                                        </div>
                                        <div class="d-flex justify-content-between small text-muted">
                                            <span><i class="fas fa-check-circle"></i> {{ $calificadas }}/{{ $total }} calificadas</span>
                                            <span>{{ number_format($porcentaje, 0) }}%</span>
                                        </div>
                                        <a href="{{ route('teacher.grades') }}" class="btn btn-sm btn-outline-primary w-100 mt-3">
                                            <i class="fas fa-edit"></i> Registrar Calificaciones
                                        </a>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-book fa-4x text-muted mb-3"></i>
                            <h5 class="text-muted">No tienes cursos asignados</h5>
                            <p class="text-muted">Contacta al administrador para que te asigne materias</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        // Inicializar tooltips si existen
        $('[data-bs-toggle="tooltip"]').tooltip();
    });
</script>
@endpush