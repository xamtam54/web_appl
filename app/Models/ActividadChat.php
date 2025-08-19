<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActividadChat extends Model
{
    protected $fillable = ['participacion_id', 'ultimo_visto', 'activo', 'mensajes_no_leidos'];

    protected $casts = [
        'ultimo_visto' => 'datetime',
        'activo' => 'boolean',
    ];

    public function participacion()
    {
        return $this->belongsTo(ParticipacionChat::class, 'participacion_id');
    }

}
