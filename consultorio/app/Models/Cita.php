<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cita extends Model
{
    use HasFactory;

    protected $table = 'citas';

    protected $fillable = [
        'fecha_reservacion',
        'fecha_creacion',
        'medicos_id',
        'clientes_id',
        'estatus_id'
    ];

    protected $casts = [
        'id' => 'integer',
        'fecha_reservacion' => 'datetime',
        'fecha_creacion' => 'datetime',
        'medicos_id' => 'integer',
        'clientes_id' => 'integer',
        'estatus_id' => 'integer'
    ];

    public function medico()
    {
        return $this->belongsTo(Medico::class, 'medicos_id');
    }
    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'clientes_id');
    }
    public function estatus()
    {
        return $this->belongsTo(Estatus::class, 'estatus_id');
    }
    public function serviciosCitas()
    {
        return $this->hasMany(ServiciosCita::class, 'citas_id');
    }
}
