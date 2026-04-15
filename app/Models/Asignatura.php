<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Asignatura extends Model
{
    protected $table = 'asignatura';
    protected $primaryKey = 'id_asignatura';
    public $timestamps = false;
    
    protected $fillable = [
        'id_asignatura',
        'nombre_asignatura',
        'creditos'
    ];
    
    public function docenteAsignaturas()
    {
        return $this->hasMany(DocenteAsignatura::class, 'id_asignatura', 'id_asignatura');
    }
}