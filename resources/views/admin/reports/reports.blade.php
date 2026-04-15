@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header bg-white">
            <h4 class="mb-0"><i class="fas fa-chart-line"></i> Reportes del Sistema</h4>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-3 mb-3">
                    <div class="card text-center bg-primary text-white">
                        <div class="card-body">
                            <i class="fas fa-users fa-3x"></i>
                            <h3 class="mt-2">{{ $totalUsuarios }}</h3>
                            <p>Total Usuarios</p>
                            <a href="{{ route('admin.reports.usuarios') }}" class="btn btn-light btn-sm">Ver detalle</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card text-center bg-success text-white">
                        <div class="card-body">
                            <i class="fas fa-user-graduate fa-3x"></i>
                            <h3 class="mt-2">{{ $totalAlumnos }}</h3>
                            <p>Total Alumnos</p>
                            <a href="{{ route('admin.reports.academicos') }}" class="btn btn-light btn-sm">Ver detalle</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card text-center bg-info text-white">
                        <div class="card-body">
                            <i class="fas fa-chalkboard-teacher fa-3x"></i>
                            <h3 class="mt-2">{{ $totalDocentes }}</h3>
                            <p>Total Docentes</p>
                            <a href="#" class="btn btn-light btn-sm">Ver detalle</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card text-center bg-warning text-white">
                        <div class="card-body">
                            <i class="fas fa-book fa-3x"></i>
                            <h3 class="mt-2">{{ $totalAsignaturas }}</h3>
                            <p>Total Asignaturas</p>
                            <a href="#" class="btn btn-light btn-sm">Ver detalle</a>
                        </div>
                    </div>
                </div>
            </div>
            
            <hr>
            
            <div class="row mt-4">
                <div class="col-12">
                    <h5>Reportes Disponibles</h5>
                    <div class="list-group">
                        <a href="{{ route('admin.reports.usuarios') }}" class="list-group-item list-group-item-action">
                            <i class="fas fa-users"></i> Reporte de Usuarios
                        </a>
                        <a href="{{ route('admin.reports.academicos') }}" class="list-group-item list-group-item-action">
                            <i class="fas fa-graduation-cap"></i> Reporte Académico
                        </a>
                        <a href="#" class="list-group-item list-group-item-action">
                            <i class="fas fa-chart-bar"></i> Reporte de Calificaciones
                        </a>
                        <a href="#" class="list-group-item list-group-item-action">
                            <i class="fas fa-calendar"></i> Reporte de Asistencia
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection