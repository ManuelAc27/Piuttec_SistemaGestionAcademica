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
                            <i class="fas fa-calendar-alt fa-4x text-white opacity-75"></i>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h2 class="text-white mb-1 fw-bold">
                                Mi Horario
                            </h2>
                            <p class="text-white-50 mb-0 fs-5">Consulta tu horario de clases</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Horario -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom-0 pt-4">
                    <h5 class="mb-0 text-primary"><i class="fas fa-clock"></i> Horario 6° Cuatrimestre</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered text-center align-middle">
                            <thead class="table-primary">
                                <tr>
                                    <th style="width: 15%">Hora</th>
                                    <th style="width: 17%">Lunes</th>
                                    <th style="width: 17%">Martes</th>
                                    <th style="width: 17%">Miércoles</th>
                                    <th style="width: 17%">Jueves</th>
                                    <th style="width: 17%">Viernes</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="bg-light fw-bold">08:00 - 10:00</td>
                                    <td class="bg-info text-white">Programación Web</td>
                                    <td class="bg-success text-white">Redes</td>
                                    <td class="bg-info text-white">Programación Web</td>
                                    <td class="bg-success text-white">Redes</td>
                                    <td class="bg-light">-</td>
                                </tr>
                                <tr>
                                    <td class="bg-light fw-bold">10:00 - 12:00</td>
                                    <td class="bg-warning">Inglés</td>
                                    <td class="bg-danger text-white">Bases de Datos</td>
                                    <td class="bg-warning">Inglés</td>
                                    <td class="bg-danger text-white">Bases de Datos</td>
                                    <td class="bg-light">-</td>
                                </tr>
                                <tr>
                                    <td class="bg-light fw-bold">12:00 - 14:00</td>
                                    <td colspan="5" class="bg-secondary text-white">Receso</td>
                                </tr>
                                <tr>
                                    <td class="bg-light fw-bold">14:00 - 16:00</td>
                                    <td class="bg-primary text-white">Matemáticas</td>
                                    <td class="bg-light">-</td>
                                    <td class="bg-primary text-white">Matemáticas</td>
                                    <td class="bg-light">-</td>
                                    <td class="bg-light">-</td>
                                </tr>
                            </tbody>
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