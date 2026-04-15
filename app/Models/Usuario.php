<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Usuario extends Authenticatable
{
    use HasFactory, Notifiable;

    // Especificar el nombre de la tabla
    protected $table = 'usuario';
    
    // Especificar la clave primaria
    protected $primaryKey = 'id_usuario';
    
    // Deshabilitar timestamps porque tu tabla no tiene created_at/updated_at
    public $timestamps = false;
    
    // Los atributos que se pueden asignar masivamente
    protected $fillable = [
        'id_usuario',
        'id_persona',
        'username',
        'password_hash',
        'id_rol',
        'activo',
        'bloqueado',
        'intentos_fallidos',
        'ultimo_acceso'
    ];
    
    // Ocultar estos campos al serializar
    protected $hidden = [
        'password_hash',
        'remember_token',
    ];
    
    // Cast de tipos
    protected $casts = [
        'activo' => 'boolean',
        'bloqueado' => 'boolean',
        'ultimo_acceso' => 'datetime',
    ];
    
    // Método para la autenticación (Laravel espera 'password')
    public function getAuthPassword()
    {
        return $this->password_hash;
    }
    
    // Relaciones
    public function persona()
    {
        return $this->belongsTo(Persona::class, 'id_persona', 'id_persona');
    }
    
    public function rol()
    {
        return $this->belongsTo(Rol::class, 'id_rol', 'id_rol');
    }
    
    // Métodos de verificación de roles
    public function isAdmin()
    {
        return $this->rol && $this->rol->nombre_rol === 'Administrador';
    }
    
    public function isTeacher()
    {
        return $this->rol && $this->rol->nombre_rol === 'Docente';
    }
    
    public function isStudent()
    {
        return $this->rol && $this->rol->nombre_rol === 'Alumno';
    }
    
    public function isAdministrative()
    {
        return $this->rol && $this->rol->nombre_rol === 'Administrativo';
    }
}