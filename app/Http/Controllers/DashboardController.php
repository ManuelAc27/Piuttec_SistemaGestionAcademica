<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\DocenteAsignatura;
use App\Models\Calificacion;
use App\Models\Alumno;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        if (!$user || !$user->rol) {
            return redirect()->route('login');
        }
        
        $rol = $user->rol->nombre_rol;
        
        switch ($rol) {
            case 'Administrador':
                return view('dashboard.admin');
                
            case 'Docente':
                $docente = $user->persona->docente;
                
                if ($docente) {
                    // Obtener cursos del docente con alumnos inscritos
                    $cursos = DocenteAsignatura::where('id_docente', $docente->id_docente)
                        ->with(['asignatura', 'inscripciones.alumno.persona'])
                        ->get();
                    
                    $totalCursos = $cursos->count();
                    
                    // Total de alumnos inscritos en sus materias
                    $totalAlumnos = 0;
                    $calificacionesRegistradas = 0;
                    $sumaCalificaciones = 0;
                    $totalCalificaciones = 0;
                    
                    foreach ($cursos as $curso) {
                        $totalAlumnos += $curso->inscripciones->count();
                        
                        // Contar calificaciones registradas para este curso
                        foreach ($curso->inscripciones as $inscripcion) {
                            $calificacion = Calificacion::where('id_alumno', $inscripcion->id_alumno)
                                ->where('id_docente_asignatura', $curso->id_docente_asignatura)
                                ->first();
                            
                            if ($calificacion && $calificacion->evaluacion_final) {
                                $calificacionesRegistradas++;
                                $sumaCalificaciones += $calificacion->evaluacion_final;
                                $totalCalificaciones++;
                            }
                        }
                    }
                    
                    $promedioGeneral = $totalCalificaciones > 0 ? round($sumaCalificaciones / $totalCalificaciones, 1) : 0;
                    $cursosRecientes = $cursos->take(3);
                    
                    return view('dashboard.teacher', compact(
                        'totalCursos', 'totalAlumnos', 'calificacionesRegistradas', 
                        'promedioGeneral', 'cursosRecientes'
                    ));
                }
                
                return view('dashboard.teacher', [
                    'totalCursos' => 0,
                    'totalAlumnos' => 0,
                    'calificacionesRegistradas' => 0,
                    'promedioGeneral' => 0,
                    'cursosRecientes' => collect([])
                ]);
                
            case 'Alumno':
                $alumno = Alumno::where('id_alumno', $user->id_persona)->first();
                
                if ($alumno) {
                    // Obtener materias en las que está inscrito el alumno
                    $materiasInscritas = \App\Models\Inscripcion::where('id_alumno', $alumno->id_alumno)
                        ->with(['docenteAsignatura.asignatura'])
                        ->get();
                    
                    $materiasEnCurso = $materiasInscritas->count();
                    
                    // Obtener calificaciones del alumno
                    $calificaciones = Calificacion::where('id_alumno', $alumno->id_alumno)
                        ->whereNotNull('evaluacion_final')
                        ->get();
                    
                    $promedioGeneral = $calificaciones->avg('evaluacion_final') ?? 0;
                    $materiasAprobadas = $calificaciones->where('evaluacion_final', '>=', 70)->count();
                    
                    return view('dashboard.student', compact(
                        'materiasEnCurso', 'promedioGeneral', 'materiasAprobadas', 'alumno'
                    ));
                }
                
                return view('dashboard.student');
                
            // app/Http/Controllers/DashboardController.php
// Agregar el caso para 'Administrativo'

case 'Administrativo':
    $totalAlumnos = \App\Models\Alumno::count();
    $alumnosActivos = \App\Models\Alumno::where('estatus', 'Activo')->count();
    $alumnosInactivos = \App\Models\Alumno::where('estatus', 'Inactivo')->count();
    $totalDocentes = \App\Models\Docente::count();
    $alumnos = \App\Models\Alumno::with(['persona', 'carrera'])->get();
    
    return view('dashboard.administrative', compact(
        'totalAlumnos', 'alumnosActivos', 'alumnosInactivos', 
        'totalDocentes', 'alumnos'
    ));
    break;
                
            default:
                return view('dashboard.index');
        }
    }
}