<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alumno extends Model
{
    protected $table = 'alumno';
    protected $primaryKey = 'id_alumno';
    public $timestamps = false;
    
    protected $fillable = [
        'id_alumno',
        'matricula',
        'id_carrera',
        'id_periodo_actual',
        'grupo',
        'turno',
        'estatus',
        'promedio_general',
        'fecha_ingreso',
        'fecha_egreso'
    ];
    
    public function persona()
    {
        return $this->belongsTo(Persona::class, 'id_alumno', 'id_persona');
    }
    
    public function carrera()
    {
        return $this->belongsTo(Carrera::class, 'id_carrera', 'id_carrera');
    }
    
    public function periodoActual()
    {
        return $this->belongsTo(Periodo::class, 'id_periodo_actual', 'id_periodo');
    }
    
    public function calificaciones()
    {
        return $this->hasMany(Calificacion::class, 'id_alumno', 'id_alumno');
    }

    
    public function inscripciones()
    {
        return $this->hasMany(Inscripcion::class, 'id_alumno', 'id_alumno');
    }

    public function materias()
    {
        return $this->belongsToMany(DocenteAsignatura::class, 'inscripcion', 'id_alumno', 'id_docente_asignatura')
        ->withPivot('periodo', 'fecha_inscripcion');
    }
}