<?php

namespace App\Http\Controllers\Administrative;

use App\Http\Controllers\Controller;
use App\Models\Alumno;
use App\Models\Carrera;
use App\Models\Periodo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AlumnoController extends Controller
{
    public function index()
    {
        $alumnos = Alumno::with(['persona', 'carrera', 'periodoActual'])->get();
        $carreras = Carrera::where('activa', true)->get();
        $periodos = Periodo::all();
        
        return view('administrative.alumnos.index', compact('alumnos', 'carreras', 'periodos'));
    }
    
    public function edit($id)
    {
        $alumno = Alumno::with('persona')->findOrFail($id);
        $carreras = Carrera::where('activa', true)->get();
        $periodos = Periodo::all();
        
        return view('administrative.alumnos.edit', compact('alumno', 'carreras', 'periodos'));
    }
    
    public function update(Request $request, $id)
    {
        $alumno = Alumno::findOrFail($id);
        
        $request->validate([
            'grupo' => 'nullable|string|max:10',
            'turno' => 'nullable|string|in:Matutino,Vespertino,Nocturno',
            'estatus' => 'required|string|in:Activo,Inactivo,Suspendido,Egresado,Baja',
            'id_carrera' => 'nullable|exists:carrera,id_carrera',
            'id_periodo_actual' => 'nullable|exists:periodo,id_periodo'
        ]);
        
        $alumno->update([
            'grupo' => $request->grupo,
            'turno' => $request->turno,
            'estatus' => $request->estatus,
            'id_carrera' => $request->id_carrera,
            'id_periodo_actual' => $request->id_periodo_actual
        ]);
        
        return redirect()->route('administrative.alumnos.index')
            ->with('success', 'Datos del alumno actualizados exitosamente');
    }
    
    public function updateStatus(Request $request, $id)
    {
        $alumno = Alumno::findOrFail($id);
        $alumno->estatus = $request->estatus;
        $alumno->save();
        
        return response()->json(['success' => true, 'message' => 'Estatus actualizado']);
    }
    
    public function bulkUpdateGroup(Request $request)
    {
        $request->validate([
            'alumnos' => 'required|array',
            'grupo' => 'required|string|max:10',
            'turno' => 'required|string|in:Matutino,Vespertino,Nocturno'
        ]);
        
        Alumno::whereIn('id_alumno', $request->alumnos)
            ->update([
                'grupo' => $request->grupo,
                'turno' => $request->turno
            ]);
        
        return response()->json(['success' => true, 'message' => 'Grupo asignado correctamente']);
    }

// app/Http/Controllers/Administrative/AlumnoController.php
// Agregar este método

public function bulkUpdateStatus(Request $request)
{
    $request->validate([
        'ids' => 'required|array',
        'estatus' => 'required|string|in:Activo,Inactivo,Suspendido,Egresado,Baja'
    ]);
    
    \App\Models\Alumno::whereIn('id_alumno', $request->ids)
        ->update(['estatus' => $request->estatus]);
    
    return response()->json(['success' => true]);
}
}