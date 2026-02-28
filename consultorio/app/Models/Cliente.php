<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    use HasFactory;

    protected $table = 'clientes';

    protected $fillable = [
        'nombres',
        'apellido_paterno',
        'apellido_materno',
        'genero',
        'edad',
        'telefono',
        'email'
    ];

    protected $casts = [
        'id' => 'integer',
        'edad' => 'integer'
    ];

    public function citas()
    {
        return $this->hasMany(Cita::class, 'clientes_id');
    }
}
