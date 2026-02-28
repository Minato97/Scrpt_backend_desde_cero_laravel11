<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MedicosHorario extends Model
{
    use HasFactory;

    protected $table = 'medicos_horarios';

    protected $fillable = [
        'consultorio',
        'horarios_id',
        'medicos_id'
    ];

    protected $casts = [
        'horarios_id' => 'integer',
        'medicos_id' => 'integer'
    ];

    public function horario()
    {
        return $this->belongsTo(Horario::class, 'horarios_id');
    }
    public function medico()
    {
        return $this->belongsTo(Medico::class, 'medicos_id');
    }
}
