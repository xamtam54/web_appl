<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MedioRecepcion extends Model
{
    protected $table = 'medio_recepciones';

    protected $fillable = ['nombre'];

    public function solicitudes()
    {
        return $this->hasMany(Solicitud::class);
    }
}
