<?php

namespace App\Http\Controllers\Administrative;

use App\Http\Controllers\Controller;
use App\Models\Carrera;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CarreraController extends Controller
{
    public function index()
    {
        $carreras = Carrera::all();
        return view('administrative.carreras.index', compact('carreras'));
    }
    
    public function create()
    {
        return view('administrative.carreras.create');
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'nombre_carrera' => 'required|string|max:100',
            'nivel' => 'required|string',
            'duracion_cuatrimestres' => 'required|integer|min:1|max:24',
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
        
        return redirect()->route('administrative.carreras.index')
            ->with('success', 'Carrera creada exitosamente');
    }
    
    public function edit($id)
    {
        $carrera = Carrera::findOrFail($id);
        return view('administrative.carreras.edit', compact('carrera'));
    }
    
    public function update(Request $request, $id)
    {
        $carrera = Carrera::findOrFail($id);
        
        $request->validate([
            'nombre_carrera' => 'required|string|max:100',
            'nivel' => 'required|string',
            'duracion_cuatrimestres' => 'required|integer|min:1|max:24',
            'division' => 'required|string'
        ]);
        
        $carrera->update([
            'nombre_carrera' => $request->nombre_carrera,
            'nivel' => $request->nivel,
            'duracion_cuatrimestres' => $request->duracion_cuatrimestres,
            'division' => $request->division,
            'activa' => $request->has('activa')
        ]);
        
        return redirect()->route('administrative.carreras.index')
            ->with('success', 'Carrera actualizada exitosamente');
    }
    
    public function destroy($id)
    {
        $carrera = Carrera::findOrFail($id);
        
        // Verificar si tiene alumnos asociados
        if ($carrera->alumnos()->count() > 0) {
            return redirect()->route('administrative.carreras.index')
                ->with('error', 'No se puede eliminar la carrera porque tiene alumnos asociados');
        }
        
        $carrera->delete();
        
        return redirect()->route('administrative.carreras.index')
            ->with('success', 'Carrera eliminada exitosamente');
    }
    
    public function toggleStatus($id)
    {
        $carrera = Carrera::findOrFail($id);
        $carrera->activa = !$carrera->activa;
        $carrera->save();
        
        return redirect()->route('administrative.carreras.index')
            ->with('success', 'Estado de la carrera cambiado exitosamente');
    }
}