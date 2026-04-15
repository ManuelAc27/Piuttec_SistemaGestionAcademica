<?php

namespace App\Http\Controllers\Administrative;

use App\Http\Controllers\Controller;
use App\Models\Carrera;
use App\Models\Periodo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AcademicInfoController extends Controller
{
    public function index()
    {
        $carreras = Carrera::all();
        $periodos = Periodo::all();
        return view('administrative.academic.index', compact('carreras', 'periodos'));
    }
    
    // Carreras CRUD
    public function storeCarrera(Request $request)
    {
        $request->validate([
            'nombre_carrera' => 'required|string|max:100',
            'nivel' => 'required|string',
            'duracion_cuatrimestres' => 'required|integer',
            'division' => 'required|string'
        ]);
        
        $maxId = Carrera::max('id_carrera') ?? 0;
        
        Carrera::create([
            'id_carrera' => $maxId + 1,
            'nombre_carrera' => $request->nombre_carrera,
            'nivel' => $request->nivel,
            'duracion_cuatrimestres' => $request->duracion_cuatrimestres,
            'division' => $request->division,
            'activa' => true
        ]);
        
        return redirect()->route('academic.info.index')->with('success', 'Carrera creada exitosamente');
    }
    
    public function updateCarrera(Request $request, $id)
    {
        $carrera = Carrera::findOrFail($id);
        $carrera->update($request->all());
        
        return redirect()->route('academic.info.index')->with('success', 'Carrera actualizada');
    }
    
    public function destroyCarrera($id)
    {
        try {
            Carrera::destroy($id);
            return redirect()->route('academic.info.index')->with('success', 'Carrera eliminada');
        } catch (\Exception $e) {
            return redirect()->route('academic.info.index')->with('error', 'No se puede eliminar la carrera');
        }
    }
    
    // Periodos CRUD
    public function storePeriodo(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:50',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date|after:fecha_inicio'
        ]);
        
        $maxId = Periodo::max('id_periodo') ?? 0;
        
        Periodo::create([
            'id_periodo' => $maxId + 1,
            'nombre' => $request->nombre,
            'fecha_inicio' => $request->fecha_inicio,
            'fecha_fin' => $request->fecha_fin,
            'activo' => true
        ]);
        
        return redirect()->route('academic.info.index')->with('success', 'Periodo creado exitosamente');
    }
    
    public function updatePeriodo(Request $request, $id)
    {
        $periodo = Periodo::findOrFail($id);
        $periodo->update($request->all());
        
        return redirect()->route('academic.info.index')->with('success', 'Periodo actualizado');
    }
    
    public function destroyPeriodo($id)
    {
        try {
            Periodo::destroy($id);
            return redirect()->route('academic.info.index')->with('success', 'Periodo eliminado');
        } catch (\Exception $e) {
            return redirect()->route('academic.info.index')->with('error', 'No se puede eliminar el periodo');
        }
    }
}