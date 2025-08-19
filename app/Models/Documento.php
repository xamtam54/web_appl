<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Documento extends Model
{
    use SoftDeletes, HasFactory;

    protected $fillable = ['nombre', 'ruta', 'tipo', 'tamano_mb', 'solicitud_id', 'mensaje_id', 'editor_id'];

    public function solicitud()
    {
        return $this->belongsTo(Solicitud::class);
    }

    public function mensaje()
    {
        return $this->belongsTo(Mensaje::class);
    }

    public function editor()
    {
        return $this->belongsTo(User::class, 'editor_id');
    }
}
