<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServiciosCita extends Model
{
    use HasFactory;

    protected $table = 'servicios_citas';

    protected $fillable = [
        'servicios_id',
        'citas_id'
    ];

    protected $casts = [
        'servicios_id' => 'integer',
        'citas_id' => 'integer'
    ];

    public function servicio()
    {
        return $this->belongsTo(Servicio::class, 'servicios_id');
    }
    public function cita()
    {
        return $this->belongsTo(Cita::class, 'citas_id');
    }
}
