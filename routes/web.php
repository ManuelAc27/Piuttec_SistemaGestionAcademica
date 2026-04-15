<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\AsignaturaController;
use App\Http\Controllers\Admin\TeacherAssignmentController;
use App\Http\Controllers\Admin\InscripcionController;
use App\Http\Controllers\Teacher\GradeController;
use App\Http\Controllers\Student\AcademicHistoryController;
use App\Http\Controllers\Administrative\StudentStatusController;
use App\Http\Controllers\Administrative\AcademicInfoController;
use App\Http\Controllers\Administrative\AlumnoController;
use App\Http\Controllers\Administrative\CarreraController;
use App\Http\Controllers\Administrative\PeriodoController;
use App\Http\Controllers\Auth\LoginController;
use Illuminate\Support\Facades\Route;

// Rutas públicas
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Rutas de autenticación
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.post');
Route::get('/register', [LoginController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [LoginController::class, 'register'])->name('register.post');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Rutas protegidas (requieren autenticación)
Route::middleware(['auth'])->group(function () {
    
    // Dashboard general
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // ========== RUTAS PARA ADMINISTRADOR ==========
    Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {
        
        Route::get('/dashboard', function () {
            return view('dashboard.admin');
        })->name('dashboard');
        
        Route::resource('inscripciones', InscripcionController::class);
        
        // Usuarios
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
        Route::get('/users/{id}/edit', [UserController::class, 'edit'])->name('users.edit');
        Route::put('/users/{id}', [UserController::class, 'update'])->name('users.update');
        Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.destroy');
        Route::patch('/users/{id}/toggle-status', [UserController::class, 'toggleStatus'])->name('users.toggle-status');
        Route::patch('/users/{id}/toggle-block', [UserController::class, 'block'])->name('users.toggle-block');
        
        // Asignaturas
        Route::resource('asignaturas', AsignaturaController::class);
        
        // Asignación de docentes
        Route::get('/teacher-assignments', [TeacherAssignmentController::class, 'index'])->name('teacher-assignments.index');
        Route::post('/teacher-assignments', [TeacherAssignmentController::class, 'store'])->name('teacher-assignments.store');
        Route::delete('/teacher-assignments/{id}', [TeacherAssignmentController::class, 'destroy'])->name('teacher-assignments.destroy');
        
        // Reportes
        Route::get('/reports', function () {
            return view('admin.reports');
        })->name('reports');
    });
    
    // ========== RUTAS PARA DOCENTE ==========
    Route::prefix('teacher')->name('teacher.')->middleware(['auth'])->group(function () {
        
        // Calificaciones
        Route::get('/grades', [GradeController::class, 'index'])->name('grades');
        Route::post('/grades/store', [GradeController::class, 'store'])->name('grades.store');
        Route::get('/grades/init/{id}', [GradeController::class, 'initCalificaciones'])->name('grades.init');
        
        // Mis Cursos
        Route::get('/my-courses', [GradeController::class, 'myCourses'])->name('courses');
    });
    
    // ========== RUTAS PARA ALUMNO ==========
    Route::prefix('student')->name('student.')->middleware(['auth'])->group(function () {
        Route::get('/academic-history', [AcademicHistoryController::class, 'index'])->name('history');
        Route::get('/grades', [AcademicHistoryController::class, 'grades'])->name('grades');
        Route::get('/kardex', [AcademicHistoryController::class, 'kardex'])->name('kardex');
        Route::get('/schedule', [AcademicHistoryController::class, 'schedule'])->name('schedule');
    });
    
    // ========== RUTAS PARA ADMINISTRATIVO ==========
    Route::prefix('administrative')->name('administrative.')->middleware(['auth'])->group(function () {
        
        // Estatus de alumnos
        Route::get('/student-status', [StudentStatusController::class, 'index'])->name('student-status.index');
        Route::post('/student-status/{id}/change', [StudentStatusController::class, 'changeStatus'])->name('student-status.change');
        Route::post('/student-status/bulk-change', [StudentStatusController::class, 'bulkChange'])->name('student-status.bulk');
        
        // Información académica
        Route::get('/academic-info', [AcademicInfoController::class, 'index'])->name('academic-info.index');
        
        // Gestión de Carreras
        Route::resource('carreras', CarreraController::class);
        Route::patch('carreras/{id}/toggle-status', [CarreraController::class, 'toggleStatus'])->name('carreras.toggle-status');
        
        // Gestión de Periodos
        Route::resource('periodos', PeriodoController::class);
        Route::patch('periodos/{id}/set-active', [PeriodoController::class, 'setActive'])->name('periodos.set-active');
        
        // Gestión de Alumnos (Grupos y Estatus)
        Route::resource('alumnos', AlumnoController::class);
        
        // Cambio de estatus (rutas adicionales)
        Route::patch('alumnos/{id}/update-status', [AlumnoController::class, 'updateStatus'])->name('alumnos.update-status');
        Route::post('alumnos/bulk-status', [AlumnoController::class, 'bulkUpdateStatus'])->name('alumnos.bulk-status');
        Route::post('alumnos/bulk-group', [AlumnoController::class, 'bulkUpdateGroup'])->name('alumnos.bulk-group');
    });
});