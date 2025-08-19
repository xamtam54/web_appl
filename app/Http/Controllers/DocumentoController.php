<?php

namespace App\Http\Controllers;

use App\Models\Documento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class DocumentoController extends Controller
{
    /**
     * Guardar un nuevo documento relacionado a una solicitud o mensaje
     */
    public function store(Request $request)
    {
        $request->validate([
            'solicitud_id' => 'required|exists:solicitudes,id',
            'mensaje_id' => 'nullable|exists:mensajes,id',
            'documentos.*' => 'required|file|max:5120', // máx 5MB
        ]);

        $documentosCreados = [];

        foreach ($request->file('documentos') as $archivo) {
            $ruta = $archivo->store('documentos', 'public');

            $documentosCreados[] = Documento::create([
                'nombre' => $archivo->getClientOriginalName(),
                'ruta' => "storage/$ruta",
                'tipo' => $archivo->getClientMimeType(),
                'tamano_mb' => round($archivo->getSize() / 1048576, 2),
                'solicitud_id' => $request->solicitud_id,
                'mensaje_id' => $request->mensaje_id,
                'editor_id' => Auth::id(),
            ]);
        }

        return back()->with('success', count($documentosCreados).' documento(s) subido(s) correctamente.');
    }

    /**
     * Mostrar o descargar un documento
     */
    public function show($id)
    {
        $documento = Documento::findOrFail($id);

        // Mostrar en navegador si es PDF o imagen
        if (in_array($documento->tipo, ['application/pdf', 'image/png', 'image/jpeg'])) {
            return response()->file(public_path($documento->ruta));
        }

        // Forzar descarga para otros tipos
        return response()->download(public_path($documento->ruta), $documento->nombre);
    }

    /**
     * Descargar directamente el documento
     */
    public function download($id)
    {
        $documento = Documento::findOrFail($id);

        return response()->download(public_path($documento->ruta), $documento->nombre);
    }

    /**
     * Eliminar un documento
     */
    public function destroy($id)
    {
        $documento = Documento::findOrFail($id);

        // Eliminar el archivo físico
        if (file_exists(public_path($documento->ruta))) {
            unlink(public_path($documento->ruta));
        }

        $documento->delete();

        return back()->with('success', 'Documento eliminado correctamente.');
    }
}
