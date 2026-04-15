<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Docente;
use App\Models\Asignatura;
use App\Models\DocenteAsignatura;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TeacherAssignmentController extends Controller
{
    public function index()
    {
        $docentes = Docente::with('persona')->get();
        $asignaturas = Asignatura::all();
        $asignaciones = DocenteAsignatura::with(['docente.persona', 'asignatura'])->get();
        
        return view('admin.teacher-assignments.index', compact('docentes', 'asignaturas', 'asignaciones'));
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'id_docente' => 'required|exists:docente,id_docente',
            'id_asignatura' => 'required|exists:asignatura,id_asignatura',
        ]);
        
        $maxId = DocenteAsignatura::max('id_docente_asignatura') ?? 0;
        
        DocenteAsignatura::create([
            'id_docente_asignatura' => $maxId + 1,
            'id_docente' => $request->id_docente,
            'id_asignatura' => $request->id_asignatura,
        ]);
        
        return redirect()->route('admin.teacher-assignments.index')
            ->with('success', 'Asignación creada exitosamente');
    }
    
    public function destroy($id)
    {
        DocenteAsignatura::destroy($id);
        
        return redirect()->route('admin.teacher-assignments.index')
            ->with('success', 'Asignación eliminada');
    }
}