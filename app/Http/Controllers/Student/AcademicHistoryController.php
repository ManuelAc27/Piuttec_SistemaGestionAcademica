<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Alumno;
use App\Models\Calificacion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AcademicHistoryController extends Controller
{
    public function index()
    {
        $usuario = Auth::user();
        $alumno = Alumno::where('id_alumno', $usuario->id_persona)->first();
        
        if (!$alumno) {
            return redirect()->route('dashboard')->with('error', 'No eres un alumno registrado');
        }
        
        $calificaciones = Calificacion::where('id_alumno', $alumno->id_alumno)
            ->with(['docenteAsignatura.asignatura'])
            ->get();
            
        return view('student.history.index', compact('alumno', 'calificaciones'));
    }
    
    public function grades()
    {
        $usuario = Auth::user();
        $alumno = Alumno::where('id_alumno', $usuario->id_persona)->first();
        
        $calificaciones = Calificacion::where('id_alumno', $alumno->id_alumno)
            ->with(['docenteAsignatura.asignatura'])
            ->get();
            
        return view('student.grades', compact('calificaciones'));
    }
    
    public function kardex()
    {
        $usuario = Auth::user();
        $alumno = Alumno::where('id_alumno', $usuario->id_persona)->first();
        
        $calificaciones = Calificacion::where('id_alumno', $alumno->id_alumno)
            ->with(['docenteAsignatura.asignatura'])
            ->get();
            
        $promedio = $calificaciones->avg('evaluacion_final') ?? 0;
        
        return view('student.kardex', compact('alumno', 'calificaciones', 'promedio'));
    }
    
    public function schedule()
    {
        return view('student.schedule');
    }
}