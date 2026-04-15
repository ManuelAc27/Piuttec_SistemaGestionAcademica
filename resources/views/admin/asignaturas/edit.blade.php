@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header bg-white">
            <h4 class="mb-0"><i class="fas fa-edit"></i> Editar Asignatura</h4>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.asignaturas.update', $asignatura->id_asignatura) }}">
                @csrf
                @method('PUT')
                
                <div class="mb-3">
                    <label class="form-label">Nombre de la Asignatura</label>
                    <input type="text" name="nombre_asignatura" class="form-control @error('nombre_asignatura') is-invalid @enderror" 
                           value="{{ old('nombre_asignatura', $asignatura->nombre_asignatura) }}" required>
                    @error('nombre_asignatura')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Créditos</label>
                    <input type="number" name="creditos" class="form-control @error('creditos') is-invalid @enderror" 
                           value="{{ old('creditos', $asignatura->creditos) }}" min="1" max="12" required>
                    @error('creditos')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>
                
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Actualizar
                </button>
                <a href="{{ route('admin.asignaturas.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Cancelar
                </a>
            </form>
        </div>
    </div>
</div>
@endsection