@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header">
            <h4><i class="fas fa-plus"></i> Nueva Asignatura</h4>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.asignaturas.store') }}">
                @csrf
                <div class="mb-3">
                    <label>Nombre de la Asignatura</label>
                    <input type="text" name="nombre_asignatura" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Créditos</label>
                    <input type="number" name="creditos" class="form-control" min="1" max="12" required>
                </div>
                <button type="submit" class="btn btn-primary">Guardar</button>
                <a href="{{ route('admin.asignaturas.index') }}" class="btn btn-secondary">Cancelar</a>
            </form>
        </div>
    </div>
</div>
@endsection