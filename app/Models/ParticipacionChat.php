<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ParticipacionChat extends Model
{
    use HasFactory;

    protected $table = 'participaciones_chat';

    protected $fillable = ['solicitud_id', 'usuario_id', 'grupo_id'];

    public function solicitud()
    {
        return $this->belongsTo(Solicitud::class);
    }

    public function usuario()
    {
        return $this->belongsTo(User::class);
    }

    public function grupo()
    {
        return $this->belongsTo(Grupo::class);
    }

    public function actividad()
    {
        return $this->hasOne(ActividadChat::class, 'participacion_id');
    }

    /**
     * Determinar si la participación pertenece a un usuario individual.
     */
    public function esUsuario()
    {
        return !is_null($this->usuario_id);
    }

    /**
     * Determinar si la participación pertenece a un grupo.
     */
    public function esGrupo()
    {
        return !is_null($this->grupo_id);
    }
}
