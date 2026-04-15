<?php

namespace App\Http\Controllers\Administrative;

use App\Http\Controllers\Controller;
use App\Models\Periodo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PeriodoController extends Controller
{
    public function index()
    {
        $periodos = Periodo::all();
        return view('administrative.periodos.index', compact('periodos'));
    }
    
    public function create()
    {
        return view('administrative.periodos.create');
    }
    
    public function store(Request $request)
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
            'activo' => false
        ]);
        
        return redirect()->route('administrative.periodos.index')
            ->with('success', 'Periodo creado exitosamente');
    }
    
    public function edit($id)
    {
        $periodo = Periodo::findOrFail($id);
        return view('administrative.periodos.edit', compact('periodo'));
    }
    
    public function update(Request $request, $id)
    {
        $periodo = Periodo::findOrFail($id);
        
        $request->validate([
            'nombre' => 'required|string|max:50',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date|after:fecha_inicio'
        ]);
        
        $periodo->update([
            'nombre' => $request->nombre,
            'fecha_inicio' => $request->fecha_inicio,
            'fecha_fin' => $request->fecha_fin
        ]);
        
        return redirect()->route('administrative.periodos.index')
            ->with('success', 'Periodo actualizado exitosamente');
    }
    
    public function destroy($id)
    {
        $periodo = Periodo::findOrFail($id);
        $periodo->delete();
        
        return redirect()->route('administrative.periodos.index')
            ->with('success', 'Periodo eliminado exitosamente');
    }
    
    public function setActive($id)
    {
        // Desactivar todos los periodos
        Periodo::query()->update(['activo' => false]);
        
        // Activar el periodo seleccionado
        $periodo = Periodo::findOrFail($id);
        $periodo->activo = true;
        $periodo->save();
        
        return redirect()->route('administrative.periodos.index')
            ->with('success', 'Periodo activado exitosamente');
    }
}