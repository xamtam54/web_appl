<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Grupo;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class GrupoController extends Controller
{

    /**
     * Mostrar lista de grupos
     */
    public function index()
    {
        $grupos = Grupo::with('creador')->paginate(10);
        return view('grupos.index', compact('grupos'));
    }

    /**
     * Mostrar formulario para crear grupo
     */
    public function create()
    {
        return view('grupos.create');
    }

    /**
     * Guardar un nuevo grupo
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:100',
            'descripcion' => 'nullable|string|max:255',
            'contrasena' => 'nullable|string|max:255'
        ]);

        // Crear grupo
        $grupo = Grupo::create([
            'creador_id' => Auth::id(),
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion,
            'contrasena' => $request->contrasena,
            'codigo' => strtoupper(Str::random(8)), // Código único para unirse
        ]);

        // Asociar creador como participante y administrador
        $grupo->usuarios()->attach(Auth::id(), [
            'es_administrador' => true,
            'bloqueado' => false
        ]);

        return redirect()->route('grupos.index')->with('success', 'Grupo creado correctamente.');
    }


    /**
     * Mostrar formulario de edición
     */
    public function edit(Grupo $grupo)
    {
        return view('grupos.edit', compact('grupo'));
    }

    /**
     * Actualizar grupo
     */
    public function update(Request $request, Grupo $grupo)
    {
        $request->validate([
            'nombre' => 'required|string|max:100',
            'descripcion' => 'nullable|string|max:255',
            'contrasena' => 'nullable|string|max:255'
        ]);

        $grupo->update([
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion,
            'contrasena' => $request->contrasena,
        ]);

        return redirect()->route('grupos.index')->with('success', 'Grupo actualizado correctamente.');
    }

    /**
     * Eliminar grupo (SoftDelete)
     */
    public function destroy(Grupo $grupo)
    {
        $grupo->delete();

        return redirect()->route('grupos.index')->with('success', 'Grupo eliminado correctamente.');
    }
// Mostrar participantes y formulario para agregar nuevos
public function participantes(Grupo $grupo)
{
    // Participantes actuales
    $participantes = $grupo->usuarios()->get();

    // Usuarios que NO están en el grupo
    $usuariosDisponibles = User::whereDoesntHave('grupos', function ($q) use ($grupo) {
        $q->where('grupos.id', $grupo->id);
    })->get();

    return view('grupos.participantes', compact('grupo', 'participantes', 'usuariosDisponibles'));
}

// Guardar nuevo participante
public function agregarParticipante(Request $request, Grupo $grupo)
{
    $request->validate([
        'usuario_id' => 'required|exists:users,id',
    ]);

if (!$grupo->usuarios()->where('users.id', $request->usuario_id)->exists()) {
    $grupo->usuarios()->attach($request->usuario_id, [
        'es_administrador' => false,
        'bloqueado' => false
    ]);
}


    return redirect()->route('grupos.participantes', $grupo->id)
                     ->with('success', 'Usuario agregado correctamente.');
}


    public function misgrupos()
    {
        $userId = Auth::id();

        // 1. Grupos creados por mí
        $gruposCreados = Grupo::where('creador_id', $userId)->get();

        // 2. Grupos donde soy administrador (en la tabla pivot)
        $gruposAdministrador = Grupo::whereHas('usuarios', function ($q) use ($userId) {
            $q->where('usuario_id', $userId)
              ->where('es_administrador', true);
        })->get();

        // 3. Grupos donde participo como usuario normal
        $gruposParticipante = Grupo::whereHas('usuarios', function ($q) use ($userId) {
            $q->where('usuario_id', $userId)
              ->where('es_administrador', false);
        })->get();

        return view('grupos.mis-grupos', [
            'gruposCreados'      => $gruposCreados,
            'gruposAdministrador'=> $gruposAdministrador,
            'gruposParticipante' => $gruposParticipante
        ]);
    }

}
