<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Calificacion extends Model
{
    protected $table = 'calificacion';
    protected $primaryKey = 'id_calificacion';
    public $timestamps = false;
    
    protected $fillable = [
        'id_calificacion',
        'id_alumno',
        'id_docente_asignatura',
        'parcial_1',
        'parcial_2',
        'parcial_3',
        'evaluacion_final'
    ];
    
    public function alumno()
    {
        return $this->belongsTo(Alumno::class, 'id_alumno', 'id_alumno');
    }
    
    public function docenteAsignatura()
    {
        return $this->belongsTo(DocenteAsignatura::class, 'id_docente_asignatura', 'id_docente_asignatura');
    }
    
    public function getPromedioAttribute()
    {
        return round(($this->parcial_1 * 0.3) + ($this->parcial_2 * 0.3) + ($this->parcial_3 * 0.4), 1);
    }
}