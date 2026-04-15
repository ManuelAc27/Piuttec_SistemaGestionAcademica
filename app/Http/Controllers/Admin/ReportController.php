<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Usuario;
use App\Models\Alumno;
use App\Models\Docente;
use App\Models\Asignatura;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index()
    {
        $totalUsuarios = Usuario::count();
        $totalAlumnos = Alumno::count();
        $totalDocentes = Docente::count();
        $totalAsignaturas = Asignatura::count();
        
        return view('admin.reports', compact(
            'totalUsuarios', 'totalAlumnos', 'totalDocentes', 'totalAsignaturas'
        ));
    }
    
    public function usuarios()
    {
        $usuarios = Usuario::with('persona', 'rol')->get();
        return view('admin.reports.usuarios', compact('usuarios'));
    }
    
    public function academicos()
    {
        $alumnos = Alumno::with('persona', 'carrera')->get();
        return view('admin.reports.academicos', compact('alumnos'));
    }
}