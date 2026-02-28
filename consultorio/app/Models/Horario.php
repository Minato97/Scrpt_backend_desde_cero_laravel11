<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Horario extends Model
{
    use HasFactory;

    protected $table = 'horarios';

    protected $fillable = [
        'dia',
        'hora_entrada',
        'hora_salida',
        'hora_inicio_receso',
        'hora_fin_receso'
    ];

    protected $casts = [
        'id' => 'integer'
    ];

    public function medicosHorarios()
    {
        return $this->hasMany(MedicosHorario::class, 'horarios_id');
    }
}
