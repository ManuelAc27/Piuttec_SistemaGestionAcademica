@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card border-0 shadow-lg">
        <div class="card-header bg-white border-bottom-0 pt-4">
            <h4 class="mb-0 text-primary"><i class="fas fa-plus"></i> Nueva Carrera</h4>
            <p class="text-muted mt-2">Registra una nueva carrera en el sistema</p>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('administrative.carreras.store') }}">
                @csrf
                
                <div class="mb-3">
                    <label class="form-label fw-bold">Nombre de la Carrera</label>
                    <input type="text" name="nombre_carrera" class="form-control @error('nombre_carrera') is-invalid @enderror" 
                           value="{{ old('nombre_carrera') }}" placeholder="Ej: Ingeniería en Sistemas Computacionales" required>
                    @error('nombre_carrera')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Nivel</label>
                        <select name="nivel" class="form-select @error('nivel') is-invalid @enderror" required>
                            <option value="">Seleccione un nivel</option>
                            <option value="TSU">TSU</option>
                            <option value="Licenciatura">Licenciatura</option>
                            <option value="Ingeniería">Ingeniería</option>
                            <option value="Maestría">Maestría</option>
                            <option value="Doctorado">Doctorado</option>
                        </select>
                        @error('nivel')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Duración (cuatrimestres)</label>
                        <input type="number" name="duracion_cuatrimestres" class="form-control @error('duracion_cuatrimestres') is-invalid @enderror" 
                               value="{{ old('duracion_cuatrimestres') }}" min="1" max="24" placeholder="Ej: 12" required>
                        @error('duracion_cuatrimestres')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label fw-bold">División</label>
                    <input type="text" name="division" class="form-control @error('division') is-invalid @enderror" 
                           value="{{ old('division') }}" placeholder="Ej: Ingenierías" required>
                    @error('division')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>
                
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Guardar Carrera
                    </button>
                    <a href="{{ route('administrative.carreras.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Cancelar
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection