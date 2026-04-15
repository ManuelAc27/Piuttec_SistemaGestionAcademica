<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Asignatura;
use Illuminate\Http\Request;

class AsignaturaController extends Controller
{
    public function index()
    {
        $asignaturas = Asignatura::all();
        return view('admin.asignaturas.index', compact('asignaturas'));
    }
    
    public function create()
    {
        return view('admin.asignaturas.create');
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'nombre_asignatura' => 'required|string|max:100',
            'creditos' => 'required|integer|min:1|max:12'
        ]);
        
        $maxId = Asignatura::max('id_asignatura') ?? 0;
        
        Asignatura::create([
            'id_asignatura' => $maxId + 1,
            'nombre_asignatura' => $request->nombre_asignatura,
            'creditos' => $request->creditos
        ]);
        
        return redirect()->route('admin.asignaturas.index')
            ->with('success', 'Asignatura creada exitosamente');
    }
    
    public function edit($id)
    {
        $asignatura = Asignatura::findOrFail($id);
        return view('admin.asignaturas.edit', compact('asignatura'));
    }
    
    public function update(Request $request, $id)
    {
        $asignatura = Asignatura::findOrFail($id);
        
        $request->validate([
            'nombre_asignatura' => 'required|string|max:100',
            'creditos' => 'required|integer|min:1|max:12'
        ]);
        
        $asignatura->update([
            'nombre_asignatura' => $request->nombre_asignatura,
            'creditos' => $request->creditos
        ]);
        
        return redirect()->route('admin.asignaturas.index')
            ->with('success', 'Asignatura actualizada');
    }
    
    public function destroy($id)
    {
        $asignatura = Asignatura::findOrFail($id);
        $asignatura->delete();
        
        return redirect()->route('admin.asignaturas.index')
            ->with('success', 'Asignatura eliminada');
    }
}