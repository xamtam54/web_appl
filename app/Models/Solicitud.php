<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Solicitud extends Model
{
    use SoftDeletes,  HasFactory;

    protected $table = 'solicitudes';

    protected $fillable = [
        'numero_radicado', 'tipo_solicitud_id', 'remitente', 'asunto', 'contenido',
        'medio_recepcion_id', 'fecha_ingreso', 'fecha_vencimiento',
        'usuario_id', 'estado_id', 'completada'
    ];

    protected $casts = [
        'completada' => 'boolean',
        'fecha_ingreso' => 'date',
        'fecha_vencimiento' => 'date',
    ];

    public function tipo()
    {
        return $this->belongsTo(TipoSolicitud::class, 'tipo_solicitud_id');
    }

    public function estado()
    {
        return $this->belongsTo(EstadoSolicitud::class, 'estado_id');
    }

    public function medioRecepcion()
    {
        return $this->belongsTo(MedioRecepcion::class, 'medio_recepcion_id');
    }

    public function usuario()
    {
        return $this->belongsTo(User::class);
    }

    public function mensajes()
    {
        return $this->hasMany(Mensaje::class);
    }

    public function documentos()
    {
        return $this->hasMany(Documento::class);
    }

    public function participantes()
    {
        return $this->hasMany(ParticipacionChat::class);
    }
    public function grupos()
    {
        return $this->belongsToMany(
            Grupo::class,
            'participaciones_chat',
            'solicitud_id',
            'grupo_id'
        )->whereNotNull('grupo_id');
    }

      /* -----------------------------
     | Scopes para filtros
     -----------------------------*/
    public function scopePendientes($query)
    {
        return $query->where('completada', false);
    }

    public function scopePorUsuario($query, $usuarioId)
    {
        return $query->where('usuario_id', $usuarioId);
    }

    /* -----------------------------
     | Métodos de negocio
     -----------------------------*/

    // Marcar solicitud como completada
    public function marcarComoCompletada()
    {
        $this->completada = true;
        $this->save();
    }

    // Agregar un mensaje a la solicitud
    public function agregarMensaje($usuarioId, $contenido, $documentos = [])
    {
        $mensaje = $this->mensajes()->create([
            'remitente_id' => $usuarioId,
            'contenido' => $contenido,
        ]);

        // Si hay documentos adjuntos
        foreach ($documentos as $doc) {
            $mensaje->documentos()->create([
                'nombre' => $doc['nombre'],
                'ruta' => $doc['ruta'],
                'tipo' => $doc['tipo'] ?? null,
                'tamano_mb' => $doc['tamano_mb'] ?? 0,
                'editor_id' => $usuarioId,
            ]);
        }

        // Actualizar contadores de no leídos para los demás participantes
        $this->participantes()
            ->where('usuario_id', '!=', $usuarioId)
            ->increment('mensajes_no_leidos');

        return $mensaje;
    }
}
