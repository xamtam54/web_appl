<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Spatie\SimpleExcel\SimpleExcelWriter;

class UserController extends Controller
{
    /**
     * Lista de usuarios con filtros
     */
    public function index(Request $request)
    {
        $query = User::query()->with('roles');

        // Filtro de búsqueda por texto
        if ($request->filled('search')) {
            $query->where(function($q) use ($request){
                $q->where('name', 'like', "%{$request->search}%")
                  ->orWhere('email', 'like', "%{$request->search}%")
                  ->orWhere('username', 'like', "%{$request->search}%");
            });
        }

        // Filtro por rol usando Spatie
        if ($request->filled('role')) {
            $query->whereHas('roles', function($q) use ($request) {
                $q->where('name', $request->role);
            });
        }

        $users = $query->orderBy('id','desc')->paginate(10);
        $roles = Role::pluck('name', 'name'); // Para los filtros

        return view('usuarios.index', compact('users', 'roles'));
    }

    /**
     * Mostrar formulario de creación
     */
    public function create()
    {
        $roles = Role::pluck('name', 'name');
        return view('usuarios.create', compact('roles'));
    }

    /**
     * Guardar nuevo usuario
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users',
            'email' => 'nullable|email|unique:users',
            'password' => 'required|string|min:6|confirmed',
            'role' => 'required|string',
        ]);

        $user = User::create([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'password' => bcrypt($request->password),
        ]);

        $user->assignRole($request->role);

        return redirect()->route('usuarios.index')->with('success','Usuario creado correctamente.');
    }

    /**
     * Formulario de edición
     */
    public function edit(User $usuario)
    {
        $roles = Role::pluck('name', 'name');
        return view('usuarios.edit', compact('usuario', 'roles'));
    }

    /**
     * Actualizar usuario
     */
    public function update(Request $request, User $usuario)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username,'.$usuario->id,
            'email' => 'nullable|email|unique:users,email,'.$usuario->id,
            'password' => 'nullable|string|min:6|confirmed',
            'role' => 'required|string',
        ]);

        $data = $request->only('name','username','email');
        if ($request->filled('password')) {
            $data['password'] = bcrypt($request->password);
        }

        $usuario->update($data);
        $usuario->syncRoles([$request->role]);

        return redirect()->route('usuarios.index')->with('success','Usuario actualizado correctamente.');
    }

    /**
     * Eliminar usuario
     */
    public function destroy(User $usuario)
    {
        $usuario->delete();
        return back()->with('success','Usuario eliminado correctamente.');
    }

   public function generateRandom(Request $request)
    {
        $request->validate([
            'cantidad' => 'required|integer|min:1|max:100',
            'role' => 'required|string',
        ]);

        $cantidad = $request->cantidad;
        $roleName = $request->role;

        $usersData = [];

        for ($i = 0; $i < $cantidad; $i++) {
            $username = 'user_' . Str::random(5);
            $password = Str::random(8);

            $user = \App\Models\User::create([
                'name' => ucfirst(Str::random(7)),
                'username' => $username,
                'password' => bcrypt($password),
            ]);

            $user->assignRole($roleName);

            $usersData[] = [
                'Nombre' => $user->name,
                'Usuario' => $username,
                'Contraseña' => $password,
                'Rol' => $roleName,
            ];
        }

        $filePath = storage_path('app/public/usuarios_generados.xlsx');

        SimpleExcelWriter::create($filePath)
            ->addRows($usersData);

        return response()->download($filePath)->deleteFileAfterSend(true);
    }
}
