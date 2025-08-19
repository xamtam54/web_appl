<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EstadoSolicitud extends Model
{
    protected $table = 'estado_solicitudes';

    protected $fillable = ['nombre', 'descripcion'];

    public function solicitudes()
    {
        return $this->hasMany(Solicitud::class, 'estado_id');
    }
}
