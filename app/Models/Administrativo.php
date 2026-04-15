<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Administrativo extends Model
{
    protected $table = 'administrativo';
    protected $primaryKey = 'id_administrativo';
    public $timestamps = false;
    
    protected $fillable = [
        'id_administrativo',
        'area',
        'cargo'
    ];
    
    public function persona()
    {
        return $this->belongsTo(Persona::class, 'id_administrativo', 'id_persona');
    }
}