<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\DocenteAsignatura;
use App\Models\Calificacion;
use App\Models\Inscripcion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class GradeController extends Controller
{
    // Mostrar calificaciones del docente (solo alumnos inscritos)
    public function index()
    {
        $docente = Auth::user()->persona->docente;
        
        if (!$docente) {
            return redirect()->route('dashboard')->with('error', 'No tienes asignaturas asignadas');
        }
        
        $asignaciones = DocenteAsignatura::where('id_docente', $docente->id_docente)
            ->with(['asignatura', 'inscripciones.alumno.persona'])
            ->get();
        
        // Crear un array separado para las calificaciones
        $datosAsignaciones = [];
        
        foreach ($asignaciones as $asignacion) {
            $calificacionesList = [];
            
            foreach ($asignacion->inscripciones as $inscripcion) {
                // Buscar o crear calificación
                $calificacion = Calificacion::where('id_alumno', $inscripcion->id_alumno)
                    ->where('id_docente_asignatura', $asignacion->id_docente_asignatura)
                    ->first();
                
                if (!$calificacion) {
                    $maxId = Calificacion::max('id_calificacion') ?? 0;
                    $calificacion = Calificacion::create([
                        'id_calificacion' => $maxId + 1,
                        'id_alumno' => $inscripcion->id_alumno,
                        'id_docente_asignatura' => $asignacion->id_docente_asignatura
                    ]);
                }
                
                $calificacionesList[] = (object)[
                    'id_calificacion' => $calificacion->id_calificacion,
                    'alumno' => $inscripcion->alumno,
                    'parcial_1' => $calificacion->parcial_1,
                    'parcial_2' => $calificacion->parcial_2,
                    'parcial_3' => $calificacion->parcial_3,
                    'evaluacion_final' => $calificacion->evaluacion_final
                ];
            }
            
            // Agregar la propiedad como un atributo del objeto
            $asignacion->setAttribute('calificaciones_list', $calificacionesList);
            $datosAsignaciones[] = $asignacion;
        }
        
        return view('teacher.grades.index', compact('datosAsignaciones'));
    }
    
    // Mostrar materias asignadas al docente
    public function myCourses()
    {
        $docente = Auth::user()->persona->docente;
        
        if (!$docente) {
            return redirect()->route('dashboard')->with('error', 'No eres un docente registrado');
        }
        
        $asignaciones = DocenteAsignatura::where('id_docente', $docente->id_docente)
            ->with(['asignatura', 'inscripciones.alumno.persona'])
            ->get();
        
        // Contar alumnos inscritos por materia
        foreach ($asignaciones as $asignacion) {
            $asignacion->total_alumnos = $asignacion->inscripciones->count();
        }
        
        return view('teacher.courses.index', compact('asignaciones'));
    }
    
    // Guardar calificaciones
    public function store(Request $request)
    {
        $request->validate([
            'calificaciones' => 'required|array',
            'calificaciones.*.id' => 'required|exists:calificacion,id_calificacion',
            'calificaciones.*.parcial_1' => 'nullable|numeric|min:0|max:100',
            'calificaciones.*.parcial_2' => 'nullable|numeric|min:0|max:100',
            'calificaciones.*.parcial_3' => 'nullable|numeric|min:0|max:100',
        ]);
        
        DB::beginTransaction();
        
        try {
            foreach ($request->calificaciones as $data) {
                $calificacion = Calificacion::find($data['id']);
                
                if ($calificacion) {
                    $p1 = floatval($data['parcial_1'] ?? 0);
                    $p2 = floatval($data['parcial_2'] ?? 0);
                    $p3 = floatval($data['parcial_3'] ?? 0);
                    $final = round(($p1 * 0.3) + ($p2 * 0.3) + ($p3 * 0.4), 1);
                    
                    $calificacion->update([
                        'parcial_1' => $p1 ?: null,
                        'parcial_2' => $p2 ?: null,
                        'parcial_3' => $p3 ?: null,
                        'evaluacion_final' => $final
                    ]);
                }
            }
            
            DB::commit();
            return response()->json(['success' => true, 'message' => 'Calificaciones guardadas correctamente']);
            
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Error al guardar: ' . $e->getMessage()], 500);
        }
    }
}