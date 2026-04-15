<?php

namespace App\Http\Controllers\Administrative;

use App\Http\Controllers\Controller;
use App\Models\Alumno;
use App\Models\Persona;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StudentStatusController extends Controller
{
    public function index()
    {
        $alumnos = Alumno::with(['persona', 'carrera'])->get();
        return view('administrative.status.index', compact('alumnos'));
    }
    
    public function changeStatus(Request $request, $id)
    {
        $request->validate([
            'estatus' => 'required|in:Activo,Inactivo,Suspendido,Egresado,Baja'
        ]);
        
        $alumno = Alumno::findOrFail($id);
        $alumno->estatus = $request->estatus;
        $alumno->save();
        
        return response()->json(['success' => true, 'message' => 'Estatus actualizado']);
    }
    
    public function bulkChange(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'estatus' => 'required|in:Activo,Inactivo,Suspendido,Egresado,Baja'
        ]);
        
        Alumno::whereIn('id_alumno', $request->ids)
            ->update(['estatus' => $request->estatus]);
            
        return response()->json(['success' => true, 'message' => 'Estatus actualizados']);
    }
}