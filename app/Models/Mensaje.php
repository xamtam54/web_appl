<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Mensaje extends Model
{
    use HasFactory;
    protected $table = 'mensajes';

    protected $fillable = ['solicitud_id', 'remitente_id', 'contenido', 'destacado'];

    protected $casts = [
        'destacado' => 'boolean',
    ];

    public function solicitud()
    {
        return $this->belongsTo(Solicitud::class);
    }

    public function remitente()
    {
        return $this->belongsTo(User::class, 'remitente_id');
    }

    public function documentos()
    {
        return $this->hasMany(Documento::class);
    }

    /* -----------------------------
     | Métodos de negocio
     -----------------------------*/
    public function marcarDestacado()
    {
        $this->destacado = true;
        $this->save();
    }

    public function quitarDestacado()
    {
        $this->destacado = false;
        $this->save();
    }
}
