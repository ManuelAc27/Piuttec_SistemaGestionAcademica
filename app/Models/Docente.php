<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Docente extends Model
{
    protected $table = 'docente';
    protected $primaryKey = 'id_docente';
    public $timestamps = false;
    
    protected $fillable = [
        'id_docente',
        'puesto',
        'ced_prof',
        'especialidad',
        'sueldo'
    ];
    
    public function persona()
    {
        return $this->belongsTo(Persona::class, 'id_docente', 'id_persona');
    }
    
    public function docenteAsignaturas()
    {
        return $this->hasMany(DocenteAsignatura::class, 'id_docente', 'id_docente');
    }
}