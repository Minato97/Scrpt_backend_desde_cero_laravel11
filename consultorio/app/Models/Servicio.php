<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Servicio extends Model
{
    use HasFactory;

    protected $table = 'servicios';

    protected $fillable = [
        'servicio',
        'costo',
        'duracion',
        'descripcion',
        'servicioscol'
    ];

    protected $casts = [
        'id' => 'integer',
        'costo' => 'float'
    ];

    public function serviciosCitas()
    {
        return $this->hasMany(ServiciosCita::class, 'servicios_id');
    }
}
