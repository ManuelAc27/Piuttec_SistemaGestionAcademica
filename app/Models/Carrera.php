<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Carrera extends Model
{
    protected $table = 'carrera';
    protected $primaryKey = 'id_carrera';
    public $timestamps = false;
    
    protected $fillable = [
        'id_carrera',
        'nombre_carrera',
        'nivel',
        'duracion_cuatrimestres',
        'division',
        'activa'
    ];
    
    protected $casts = [
        'activa' => 'boolean'
    ];
    
    public function alumnos()
    {
        return $this->hasMany(Alumno::class, 'id_carrera', 'id_carrera');
    }
}