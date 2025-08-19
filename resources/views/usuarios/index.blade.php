<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Gestión de Usuarios') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow sm:rounded-lg p-6 space-y-6">

                <!-- Filtros -->
                <form method="GET" class="flex flex-col md:flex-row md:items-center gap-3">
                    <input type="text" name="search" placeholder="Buscar..."
                           value="{{ request('search') }}"
                           class="border-gray-300 rounded-lg px-3 py-2 w-full md:w-1/3 shadow-sm focus:ring-blue-500 focus:border-blue-500">

                    <select name="role"
                            class="border-gray-300 rounded-lg px-3 py-2 shadow-sm focus:ring-blue-500 focus:border-blue-500 w-full md:w-auto">
                        <option value="">-- Rol --</option>
                        @foreach($roles as $rol)
                            <option value="{{ $rol }}" {{ request('role') == $rol ? 'selected' : '' }}>
                                {{ $rol }}
                            </option>
                        @endforeach
                    </select>

                    <button type="submit"
                            class="px-5 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition shadow">
                        Filtrar
                    </button>
                </form>

                @if(session('success'))
                    <div class="p-3 bg-green-100 text-green-700 rounded-lg text-sm shadow">
                        {{ session('success') }}
                    </div>
                @endif

                <a href="{{ route('usuarios.create') }}"
                   class="inline-block bg-green-600 text-white px-5 py-2 rounded-lg hover:bg-green-700 transition shadow">
                   Crear Usuario
                </a>

                <!-- Tabla responsive -->
                <div class="overflow-x-auto">
                    <table class="w-full border-collapse text-sm">
                        <thead class="bg-gray-100 text-gray-700">
                            <tr>
                                <th class="border px-4 py-2 text-left">ID</th>
                                <th class="border px-4 py-2 text-left">Nombre</th>
                                <th class="border px-4 py-2 text-left">Username</th>
                                <th class="border px-4 py-2 text-left">Email</th>
                                <th class="border px-4 py-2 text-left">Rol</th>
                                <th class="border px-4 py-2 text-center">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($users as $user)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="border px-4 py-2">{{ $user->id }}</td>
                                    <td class="border px-4 py-2">{{ $user->name }}</td>
                                    <td class="border px-4 py-2">{{ $user->username }}</td>
                                    <td class="border px-4 py-2">{{ $user->email }}</td>
                                    <td class="border px-4 py-2">{{ $user->roles->pluck('name')->join(', ') }}</td>
                                    <td class="border px-4 py-2 flex flex-wrap gap-2 justify-center">
                                        <a href="{{ route('usuarios.edit', $user) }}"
                                           class="bg-yellow-500 px-3 py-1 rounded-lg text-white hover:bg-yellow-600 text-sm">
                                           Editar
                                        </a>
                                        <form method="POST" action="{{ route('usuarios.destroy', $user) }}"
                                              onsubmit="return confirm('¿Eliminar este usuario?')">
                                            @csrf @method('DELETE')
                                            <button class="bg-red-600 px-3 py-1 rounded-lg text-white hover:bg-red-700 text-sm">
                                                Eliminar
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-gray-500">No hay usuarios.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Paginación -->
                <div class="mt-4">
                    {{ $users->links() }}
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
