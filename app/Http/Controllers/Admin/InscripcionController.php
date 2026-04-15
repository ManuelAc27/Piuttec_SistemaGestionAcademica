<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Alumno;
use App\Models\DocenteAsignatura;
use App\Models\Inscripcion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InscripcionController extends Controller
{
    public function index()
    {
        $alumnos = Alumno::with('persona')->get();
        $materias = DocenteAsignatura::with(['docente.persona', 'asignatura'])->get();
        $inscripciones = Inscripcion::with(['alumno.persona', 'docenteAsignatura.asignatura'])->get();
        
        return view('admin.inscripciones.index', compact('alumnos', 'materias', 'inscripciones'));
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'id_alumno' => 'required|exists:alumno,id_alumno',
            'id_docente_asignatura' => 'required|exists:docente_asignatura,id_docente_asignatura',
            'periodo' => 'required|string'
        ]);
        
        // Verificar si ya existe la inscripción
        $existe = Inscripcion::where('id_alumno', $request->id_alumno)
            ->where('id_docente_asignatura', $request->id_docente_asignatura)
            ->exists();
        
        if ($existe) {
            return redirect()->back()->with('error', 'El alumno ya está inscrito en esta materia');
        }
        
        $maxId = Inscripcion::max('id_inscripcion') ?? 0;
        
        Inscripcion::create([
            'id_inscripcion' => $maxId + 1,
            'id_alumno' => $request->id_alumno,
            'id_docente_asignatura' => $request->id_docente_asignatura,
            'periodo' => $request->periodo,
            'fecha_inscripcion' => now()
        ]);
        
        // Crear calificaciones para este alumno en esta materia
        $maxIdCalificacion = DB::table('calificacion')->max('id_calificacion') ?? 0;
        
        DB::table('calificacion')->insert([
            'id_calificacion' => $maxIdCalificacion + 1,
            'id_alumno' => $request->id_alumno,
            'id_docente_asignatura' => $request->id_docente_asignatura,
            'parcial_1' => null,
            'parcial_2' => null,
            'parcial_3' => null,
            'evaluacion_final' => null
        ]);
        
        return redirect()->route('admin.inscripciones.index')->with('success', 'Alumno inscrito correctamente');
    }
    
    public function destroy($id)
    {
        $inscripcion = Inscripcion::findOrFail($id);
        
        // Eliminar también las calificaciones asociadas
        DB::table('calificacion')
            ->where('id_alumno', $inscripcion->id_alumno)
            ->where('id_docente_asignatura', $inscripcion->id_docente_asignatura)
            ->delete();
        
        $inscripcion->delete();
        
        return redirect()->route('admin.inscripciones.index')->with('success', 'Inscripción eliminada');
    }
}