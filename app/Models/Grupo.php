<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Grupo extends Model
{
    use SoftDeletes;

    protected $fillable = ['creador_id', 'nombre', 'descripcion', 'contrasena', 'codigo'];

    public function creador()
    {
        return $this->belongsTo(User::class, 'creador_id');
    }

public function usuarios()
{
    return $this->belongsToMany(User::class, 'grupo_usuario', 'grupo_id', 'usuario_id')
                ->withPivot('es_administrador', 'bloqueado')
                ->withTimestamps();
}

}
