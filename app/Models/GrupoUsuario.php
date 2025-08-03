<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GrupoUsuario extends Model
{
    protected $table = 'grupo_usuario';

    protected $fillable = ['grupo_id', 'usuario_id', 'es_administrador', 'bloqueado'];

    protected $casts = [
        'es_administrador' => 'boolean',
        'bloqueado' => 'boolean',
    ];

    public function grupo()
    {
        return $this->belongsTo(Grupo::class);
    }

    public function usuario()
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }
}
