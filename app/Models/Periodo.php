<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Periodo extends Model
{
    protected $table = 'periodo';
    protected $primaryKey = 'id_periodo';
    public $timestamps = false;
    
    protected $fillable = [
        'id_periodo',
        'nombre',
        'fecha_inicio',
        'fecha_fin',
        'activo'
    ];
    
    protected $casts = [
        'activo' => 'boolean',
        'fecha_inicio' => 'date',
        'fecha_fin' => 'date'
    ];
    
    public function alumnos()
    {
        return $this->hasMany(Alumno::class, 'id_periodo_actual', 'id_periodo');
    }
    
    public function isActive()
    {
        return $this->activo;
    }
    
    public function getDuracionAttribute()
    {
        return $this->fecha_inicio->diffInDays($this->fecha_fin) . ' días';
    }
}