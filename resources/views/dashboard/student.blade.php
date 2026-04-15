@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <!-- Welcome Section - Color azul como Admin/Docente -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-lg" style="background: linear-gradient(135deg, #4361ee, #3f37c9);">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <i class="fas fa-user-graduate fa-4x text-white opacity-75"></i>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h2 class="text-white mb-1 fw-bold">
                                ¡Bienvenido, {{ Auth::user()->persona->nombre ?? Auth::user()->username }}!
                            </h2>
                            <p class="text-white-50 mb-0 fs-5">Panel de Alumno - Sistema de Gestión Académica</p>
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
                        <i class="fas fa-star fa-3x text-primary"></i>
                    </div>
                    <h2 class="fw-bold mb-0">87.5</h2>
                    <p class="text-muted mb-0">Promedio General</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm stats-card">
                <div class="card-body text-center">
                    <div class="rounded-circle bg-success bg-opacity-10 d-inline-flex p-3 mb-3">
                        <i class="fas fa-check-circle fa-3x text-success"></i>
                    </div>
                    <h2 class="fw-bold mb-0">15</h2>
                    <p class="text-muted mb-0">Materias Aprobadas</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm stats-card">
                <div class="card-body text-center">
                    <div class="rounded-circle bg-warning bg-opacity-10 d-inline-flex p-3 mb-3">
                        <i class="fas fa-hourglass-half fa-3x text-warning"></i>
                    </div>
                    <h2 class="fw-bold mb-0">3</h2>
                    <p class="text-muted mb-0">Materias en Curso</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm stats-card">
                <div class="card-body text-center">
                    <div class="rounded-circle bg-info bg-opacity-10 d-inline-flex p-3 mb-3">
                        <i class="fas fa-graduation-cap fa-3x text-info"></i>
                    </div>
                    <h2 class="fw-bold mb-0">280/360</h2>
                    <p class="text-muted mb-0">Créditos Cursados</p>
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
                        <div class="col-md-4">
                            <a href="{{ route('student.history') }}" class="btn btn-primary w-100 py-3">
                                <i class="fas fa-history me-2"></i> Ver Historial Académico
                            </a>
                        </div>
                        <div class="col-md-4">
                            <a href="{{ route('student.grades') }}" class="btn btn-success w-100 py-3">
                                <i class="fas fa-star me-2"></i> Ver Calificaciones
                            </a>
                        </div>
                        <div class="col-md-4">
                            <a href="{{ route('student.schedule') }}" class="btn btn-info w-100 py-3 text-white">
                                <i class="fas fa-calendar-alt me-2"></i> Ver Horario
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Información del Alumno -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h5 class="text-primary mb-3"><i class="fas fa-id-card me-2"></i> Información Personal</h5>
                    <div class="row mb-2">
                        <div class="col-4 text-muted">Nombre Completo:</div>
                        <div class="col-8 fw-semibold">{{ Auth::user()->persona->nombre ?? 'N/A' }} {{ Auth::user()->persona->apellido_paterno ?? '' }} {{ Auth::user()->persona->apellido_materno ?? '' }}</div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-4 text-muted">Matrícula:</div>
                        <div class="col-8 fw-semibold">20240001</div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-4 text-muted">Correo:</div>
                        <div class="col-8 fw-semibold">{{ Auth::user()->persona->correo_institucional ?? 'N/A' }}</div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-4 text-muted">Teléfono:</div>
                        <div class="col-8 fw-semibold">{{ Auth::user()->persona->telefono ?? 'N/A' }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h5 class="text-primary mb-3"><i class="fas fa-graduation-cap me-2"></i> Información Académica</h5>
                    <div class="row mb-2">
                        <div class="col-4 text-muted">Carrera:</div>
                        <div class="col-8 fw-semibold">Ingeniería en Sistemas Computacionales</div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-4 text-muted">Cuatrimestre:</div>
                        <div class="col-8 fw-semibold">6° Cuatrimestre</div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-4 text-muted">Grupo:</div>
                        <div class="col-8 fw-semibold">601</div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-4 text-muted">Turno:</div>
                        <div class="col-8 fw-semibold">Matutino</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Progreso Académico -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom-0 pt-4">
                    <h5 class="mb-0 text-primary"><i class="fas fa-chart-line"></i> Progreso Académico</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <label class="fw-bold">Avance de Carrera</label>
                            <span class="text-muted">280/360 créditos (78%)</span>
                        </div>
                        <div class="progress" style="height: 10px;">
                            <div class="progress-bar bg-success" style="width: 78%"></div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <label class="fw-bold">Rendimiento Académico</label>
                            <span class="text-muted">87.5%</span>
                        </div>
                        <div class="progress" style="height: 10px;">
                            <div class="progress-bar bg-info" style="width: 87.5%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Materias en Curso -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom-0 pt-4">
                    <h5 class="mb-0 text-primary"><i class="fas fa-book"></i> Materias en Curso</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <div class="card border-0 shadow-sm h-100">
                                <div class="card-body text-center">
                                    <div class="rounded-circle bg-primary bg-opacity-10 d-inline-flex p-3 mb-3">
                                        <i class="fas fa-code fa-2x text-primary"></i>
                                    </div>
                                    <h5 class="fw-bold">Programación Web</h5>
                                    <p class="text-muted mb-2">6° Cuatrimestre</p>
                                    <span class="badge bg-warning px-3 py-2">En curso</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="card border-0 shadow-sm h-100">
                                <div class="card-body text-center">
                                    <div class="rounded-circle bg-success bg-opacity-10 d-inline-flex p-3 mb-3">
                                        <i class="fas fa-network-wired fa-2x text-success"></i>
                                    </div>
                                    <h5 class="fw-bold">Redes</h5>
                                    <p class="text-muted mb-2">6° Cuatrimestre</p>
                                    <span class="badge bg-warning px-3 py-2">En curso</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="card border-0 shadow-sm h-100">
                                <div class="card-body text-center">
                                    <div class="rounded-circle bg-danger bg-opacity-10 d-inline-flex p-3 mb-3">
                                        <i class="fas fa-database fa-2x text-danger"></i>
                                    </div>
                                    <h5 class="fw-bold">Bases de Datos Avanzadas</h5>
                                    <p class="text-muted mb-2">6° Cuatrimestre</p>
                                    <span class="badge bg-warning px-3 py-2">En curso</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection