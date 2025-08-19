<?php

namespace App\Http\Controllers;

use App\Models\Solicitud;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\EstadoSolicitud;
use App\Models\ParticipacionChat;
use App\Models\Grupo;
use Spatie\SimpleExcel\SimpleExcelWriter;

class SolicitudController extends Controller
{
    public function index(Request $request)
    {
        $usuarioId = Auth::id();

        // Obtener IDs de solicitudes en las que participa el usuario
        $solicitudesIds = ParticipacionChat::query()
            ->where(function ($q) use ($usuarioId) {
                $q->where('usuario_id', $usuarioId)
                  ->orWhereIn('grupo_id', function ($sub) use ($usuarioId) {
                      $sub->select('grupo_id')
                          ->from('grupo_usuario')
                          ->where('usuario_id', $usuarioId);
                  });
            })
            ->pluck('solicitud_id');

        $query = Solicitud::with(['usuario', 'estado', 'grupos'])
            ->whereIn('id', $solicitudesIds)
            ->orderByDesc('fecha_ingreso');

        // Filtros
        if ($request->filled('estado_id')) {
            $query->where('estado_id', $request->estado_id);
        }

        if ($request->filled('usuario_id')) {
            $query->where('usuario_id', $request->usuario_id);
        }

        if ($request->filled('fecha_inicio') && $request->filled('fecha_fin')) {
            $query->whereBetween('fecha_ingreso', [$request->fecha_inicio, $request->fecha_fin]);
        }

        $solicitudes = $query->paginate(10)->appends($request->query());

        $usuarios = User::all();
        $estados = EstadoSolicitud::all();

        return view('solicitudes.index', compact('solicitudes', 'usuarios', 'estados'));
    }

    public function create()
    {
        return view('solicitudes.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'numero_radicado' => 'required|unique:solicitudes,numero_radicado',
            'remitente' => 'required|string|max:255',
        ]);

        $solicitud = Solicitud::create([
            'numero_radicado' => $request->numero_radicado,
            'remitente' => $request->remitente,
            'asunto' => $request->asunto,
            'contenido' => $request->contenido,
            'usuario_id' => Auth::id(),
            'tipo_solicitud_id' => $request->tipo_solicitud_id,
            'medio_recepcion_id' => $request->medio_recepcion_id,
            'estado_id' => $request->estado_id,
            'fecha_ingreso' => now(),
        ]);

        return redirect()->route('solicitudes.show', $solicitud)
                         ->with('success', 'Solicitud creada correctamente.');
    }

    public function show(Solicitud $solicitud)
    {
        return view('solicitudes.show', compact('solicitud'));
    }

    public function edit(Solicitud $solicitud)
    {
        return view('solicitudes.edit', compact('solicitud'));
    }

    public function update(Request $request, Solicitud $solicitud)
    {
        $request->validate([
            'remitente' => 'required|string|max:255',
        ]);

        $solicitud->update($request->all());

        return redirect()->route('solicitudes.index')
                         ->with('success', 'Solicitud actualizada correctamente.');
    }

    public function destroy(Solicitud $solicitud)
    {
        $solicitud->delete();

        return redirect()->route('solicitudes.index')
                         ->with('success', 'Solicitud eliminada correctamente.');
    }

    // ---------- ESTADÍSTICAS Y EXPORTACIONES -----------

    public function estadisticas(Request $request)
    {
        $query = Solicitud::with(['usuario', 'estado', 'grupos']);

        if ($request->usuario_id) {
            $query->where('usuario_id', $request->usuario_id);
        }

        if ($request->fecha_inicio) {
            $query->whereDate('fecha_ingreso', '>=', $request->fecha_inicio);
        }

        if ($request->fecha_fin) {
            $query->whereDate('fecha_ingreso', '<=', $request->fecha_fin);
        }

        $solicitudes = $query->get();

        // Agrupaciones
        $porEstado = $solicitudes->groupBy('estado.nombre')->map->count();

        $porGrupo = collect();
        foreach ($solicitudes as $s) {
            foreach ($s->grupos as $grupo) {
                $porGrupo[$grupo->nombre] = ($porGrupo[$grupo->nombre] ?? 0) + 1;
            }
        }

        $porUsuario = $solicitudes->groupBy(fn($s) => $s->usuario->name)->map->count();

        $porMes = $solicitudes->groupBy(fn($s) =>
            \Carbon\Carbon::parse($s->fecha_ingreso)->format('Y-m')
        )->map->count();

        $usuarios = User::all();
        $grupos = Grupo::all();

        return view('solicitudes.estadisticas', compact(
            'solicitudes', 'porEstado', 'porGrupo', 'porUsuario', 'porMes', 'usuarios', 'grupos'
        ));
    }

    public function exportCsv(Request $request)
    {
        $solicitudes = $this->filtrarSolicitudes($request);

        $path = storage_path('app/export_solicitudes.csv');

        SimpleExcelWriter::create($path)
            ->addRows($solicitudes->map(function ($s) {
                return [
                    'Radicado' => $s->numero_radicado,
                    'Remitente' => $s->remitente,
                    'Usuario' => $s->usuario->name,
                    'Grupos' => $s->grupos->pluck('nombre')->implode(', '),
                    'Estado' => $s->estado->nombre,
                    'Ingreso' => $s->fecha_ingreso,
                ];
            })->toArray());

        return response()->download($path)->deleteFileAfterSend();
    }

    public function exportExcel(Request $request)
    {
        $solicitudes = $this->filtrarSolicitudes($request);

        $path = storage_path('app/export_solicitudes.xlsx');

        SimpleExcelWriter::create($path)
            ->addRows($solicitudes->map(function ($s) {
                return [
                    'Radicado' => $s->numero_radicado,
                    'Remitente' => $s->remitente,
                    'Usuario' => $s->usuario->name,
                    'Grupos' => $s->grupos->pluck('nombre')->implode(', '),
                    'Estado' => $s->estado->nombre,
                    'Ingreso' => $s->fecha_ingreso,
                ];
            })->toArray());

        return response()->download($path)->deleteFileAfterSend();
    }

    private function filtrarSolicitudes(Request $request)
    {
        $query = Solicitud::with(['usuario', 'estado', 'grupos']);

        if ($request->usuario_id) {
            $query->where('usuario_id', $request->usuario_id);
        }

        if ($request->fecha_inicio) {
            $query->whereDate('fecha_ingreso', '>=', $request->fecha_inicio);
        }

        if ($request->fecha_fin) {
            $query->whereDate('fecha_ingreso', '<=', $request->fecha_fin);
        }

        return $query->get();
    }
}
