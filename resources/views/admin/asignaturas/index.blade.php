@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0"><i class="fas fa-book"></i> Gestionar Asignaturas</h4>
            <a href="{{ route('admin.asignaturas.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Nueva Asignatura
            </a>
        </div>
        <div class="card-body">
            <table class="table table-hover datatable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Créditos</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($asignaturas as $asignatura)
                    <tr>
                        <td>{{ $asignatura->id_asignatura }}</td>
                        <td>{{ $asignatura->nombre_asignatura }}</td>
                        <td>{{ $asignatura->creditos }}</td>
                        <td>
                            <a href="{{ route('admin.asignaturas.edit', $asignatura->id_asignatura) }}" class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.asignaturas.destroy', $asignatura->id_asignatura) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar esta asignatura?')">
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