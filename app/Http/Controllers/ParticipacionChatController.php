<?php

namespace App\Http\Controllers;

use App\Models\ParticipacionChat;
use App\Models\Solicitud;
use App\Models\User;
use App\Models\Grupo;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class ParticipacionChatController extends Controller
{
    use AuthorizesRequests;
    /**
     * Mostrar la lista de participantes (usuarios y grupos) de un chat/solicitud.
     */
    public function index($solicitudId)
    {
        $solicitud = Solicitud::with('usuario')->findOrFail($solicitudId);

        $this->authorize('view', $solicitud);

        $participaciones = ParticipacionChat::with(['usuario', 'grupo'])
            ->where('solicitud_id', $solicitudId)
            ->get();

        // IDs ya agregados
        $usuariosParticipantes = $participaciones->pluck('usuario_id')->filter()->toArray();
        $gruposParticipantes   = $participaciones->pluck('grupo_id')->filter()->toArray();

        // Filtrado para no mostrar los que ya están en el chat
        $usuarios = User::whereNotIn('id', $usuariosParticipantes)
            ->orderBy('name')
            ->get(['id', 'name']);

        $grupos = Grupo::whereNotIn('id', $gruposParticipantes)
            ->orderBy('nombre')
            ->get(['id', 'nombre']);

        return view('solicitudes.participacion.index', compact(
            'solicitud', 'participaciones', 'usuarios', 'grupos'
        ));
    }


    /**
     * Agregar un usuario o grupo al chat.
     */
    public function store(Request $request, $solicitudId)
    {
        $solicitud = Solicitud::findOrFail($solicitudId);
        $this->authorize('view', $solicitud);

        $request->validate([
            'usuario_id' => 'nullable|exists:users,id',
            'grupo_id'   => 'nullable|exists:grupos,id',
        ]);

        if (!$request->filled('usuario_id') && !$request->filled('grupo_id')) {
            return back()->with('error', 'Debes seleccionar al menos un usuario o un grupo.');
        }

        // Verificar si ya existe la participación
        $existe = ParticipacionChat::where('solicitud_id', $solicitudId)
            ->where(function ($q) use ($request) {
                if ($request->filled('usuario_id')) {
                    $q->where('usuario_id', $request->usuario_id);
                }
                if ($request->filled('grupo_id')) {
                    $q->where('grupo_id', $request->grupo_id);
                }
            })
            ->exists();

        if ($existe) {
            return back()->with('error', 'Este usuario o grupo ya está agregado a la solicitud.');
        }

        ParticipacionChat::create([
            'solicitud_id' => $solicitudId,
            'usuario_id'   => $request->usuario_id,
            'grupo_id'     => $request->grupo_id,
        ]);

        return back()->with('success', 'Participación agregada correctamente.');
    }


    /**
     * Eliminar la participación de un usuario o grupo.
     */
    public function destroy($solicitudId, $id)
    {
        $participacion = ParticipacionChat::where('solicitud_id', $solicitudId)
            ->where('id', $id)
            ->firstOrFail();

        $solicitud = Solicitud::findOrFail($solicitudId);

        $this->authorize('view', $solicitud);

        try {
            $participacion->delete();
            return back()->with('success', 'Participación eliminada correctamente.');
        } catch (\Exception $e) {
            return back()->with('error', 'No se pudo eliminar la participación.');
        }
    }

}
