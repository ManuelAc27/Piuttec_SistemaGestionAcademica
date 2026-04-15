<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocenteAsignatura extends Model
{
    protected $table = 'docente_asignatura';
    protected $primaryKey = 'id_docente_asignatura';
    public $timestamps = false;
    
    protected $fillable = [
        'id_docente_asignatura',
        'id_docente',
        'id_asignatura'
    ];
    
    public function docente()
    {
        return $this->belongsTo(Docente::class, 'id_docente', 'id_docente');
    }
    
    public function asignatura()
    {
        return $this->belongsTo(Asignatura::class, 'id_asignatura', 'id_asignatura');
    }
    
    public function calificaciones()
    {
        return $this->hasMany(Calificacion::class, 'id_docente_asignatura', 'id_docente_asignatura');
    }
    
    public function inscripciones()
    {
        return $this->hasMany(Inscripcion::class, 'id_docente_asignatura', 'id_docente_asignatura');
    }
}