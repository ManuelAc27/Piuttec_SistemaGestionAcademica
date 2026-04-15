<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Persona extends Model
{
    protected $table = 'persona';
    protected $primaryKey = 'id_persona';
    public $timestamps = false;
    
    protected $fillable = [
        'id_persona',
        'nombre',
        'apellido_paterno',
        'apellido_materno',
        'fecha_nacimiento',
        'sexo',
        'curp',
        'correo_institucional',
        'telefono',
        'activo',
        'fecha_registro'
    ];
    
    protected $casts = [
        'activo' => 'boolean',
        'fecha_nacimiento' => 'date',
        'fecha_registro' => 'datetime'
    ];
    
    public function usuario()
    {
        return $this->hasOne(Usuario::class, 'id_persona', 'id_persona');
    }
    
    public function alumno()
    {
        return $this->hasOne(Alumno::class, 'id_alumno', 'id_persona');
    }
    
    public function docente()
    {
        return $this->hasOne(Docente::class, 'id_docente', 'id_persona');
    }
    
    public function administrativo()
    {
        return $this->hasOne(Administrativo::class, 'id_administrativo', 'id_persona');
    }
    
    public function getNombreCompletoAttribute()
    {
        return "{$this->nombre} {$this->apellido_paterno} {$this->apellido_materno}";
    }
}