<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inscripcion extends Model
{
    protected $table = 'inscripcion';
    protected $primaryKey = 'id_inscripcion';
    public $timestamps = false;
    
    protected $fillable = [
        'id_inscripcion',
        'id_alumno',
        'id_docente_asignatura',
        'periodo',
        'fecha_inscripcion'
    ];
    
    public function alumno()
    {
        return $this->belongsTo(Alumno::class, 'id_alumno', 'id_alumno');
    }
    
    public function docenteAsignatura()
    {
        return $this->belongsTo(DocenteAsignatura::class, 'id_docente_asignatura', 'id_docente_asignatura');
    }
}