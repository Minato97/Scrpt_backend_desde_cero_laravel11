<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Medico extends Model
{
    use HasFactory;

    protected $table = 'medicos';

    protected $fillable = [
        'nombres',
        'apellido_paterno',
        'apellido_materno',
        'especialidad',
        'edad',
        'email',
        'telefono',
        'estatus_id'
    ];

    protected $casts = [
        'id' => 'integer',
        'edad' => 'integer',
        'estatus_id' => 'integer'
    ];

    public function estatus()
    {
        return $this->belongsTo(Estatus::class, 'estatus_id');
    }
    public function citas()
    {
        return $this->hasMany(Cita::class, 'medicos_id');
    }
    public function medicosHorarios()
    {
        return $this->hasMany(MedicosHorario::class, 'medicos_id');
    }
}
