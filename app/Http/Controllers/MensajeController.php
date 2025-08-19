<?php

namespace App\Http\Controllers;

use App\Models\Mensaje;
use App\Models\Solicitud;
use App\Models\Documento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class MensajeController extends Controller
{
    use AuthorizesRequests; 
    /**
     * Mostrar los mensajes de una solicitud como chat.
     */
    public function index($solicitud_id)
    {
        $solicitud = Solicitud::with([
            'usuario',                     // Usuario que creó la solicitud
            'estado',                      // Estado actual
            'documentos' => function ($q) { // Documentos asociados a la solicitud sin mensaje
                $q->whereNull('mensaje_id');
            },
            'mensajes.remitente',          // Mensajes con remitente
            'mensajes.documentos',         // Documentos asociados a mensajes
        ])->findOrFail($solicitud_id);

        $this->authorize('view', $solicitud);

        return view('solicitudes.mensajes.index', compact('solicitud'));
    }

    /**
     * Guardar un nuevo mensaje dentro de una solicitud.
     */
    public function store(Request $request, $solicitud_id)
    {
        $solicitud = Solicitud::findOrFail($solicitud_id);
        $this->authorize('view', $solicitud);

        // Validaciones
        $request->validate([
            'contenido' => 'nullable|string|max:5000',
            'documentos.*' => 'nullable|file|max:5120|mimes:pdf,jpg,jpeg,png,doc,docx,xlsx,xls',
            // solo extensiones permitidas
        ]);

        // No permitir mensajes completamente vacíos
        if (!$request->filled('contenido') && !$request->hasFile('documentos')) {
            return back()->withErrors([
                'contenido' => 'Debes escribir un mensaje o adjuntar al menos un documento.'
            ]);
        }

        // Crear mensaje
        $mensaje = Mensaje::create([
            'solicitud_id' => $solicitud_id,
            'remitente_id' => Auth::id(),
            'contenido' => $request->filled('contenido') ? $request->contenido : null,
            'destacado' => false,
        ]);

        // Procesar documentos si los hay
        if ($request->hasFile('documentos')) {
            foreach ($request->file('documentos') as $archivo) {
                // Guardar archivo en storage/app/public/documentos
                $ruta = $archivo->store('documentos', 'public');

                Documento::create([
                    'nombre' => $archivo->getClientOriginalName(),
                    'ruta' => Storage::url($ruta), // genera "storage/documentos/..."
                    'tipo' => $archivo->getClientMimeType(),
                    'tamano_mb' => round($archivo->getSize() / 1048576, 2),
                    'solicitud_id' => $solicitud_id,
                    'mensaje_id' => $mensaje->id,
                    'editor_id' => Auth::id(),
                ]);
            }
        }

        return back()->with('success', 'Mensaje enviado correctamente.');
    }
}
