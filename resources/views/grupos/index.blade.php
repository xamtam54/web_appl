<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
            Gestión de Grupos
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Mensaje de éxito --}}
            @if (session('success'))
                <div class="mb-4 font-medium text-sm text-green-600 bg-green-100 p-3 rounded shadow-sm">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Botón crear --}}
            <div class="flex justify-end mb-4">
                <a href="{{ route('grupos.create') }}"
                   class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg shadow text-sm font-medium transition">
                    + Nuevo Grupo
                </a>
            </div>

            {{-- Tabla --}}
            <div class="bg-white shadow-sm rounded-lg overflow-hidden border border-gray-200">
                <div class="overflow-x-auto">
                    <table class="min-w-full border-collapse">
                        <thead class="bg-gray-100 text-gray-700 text-sm uppercase tracking-wider">
                            <tr>
                                <th class="px-4 py-3 text-left">Nombre</th>
                                <th class="px-4 py-3 text-left">Descripción</th>
                                <th class="px-4 py-3 text-left">Código</th>
                                <th class="px-4 py-3 text-left">Creado por</th>
                                <th class="px-4 py-3 text-left">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm">
                            @forelse($grupos as $grupo)
                                <tr class="border-b hover:bg-gray-50 transition">
                                    <td class="px-4 py-3 font-medium">{{ $grupo->nombre }}</td>
                                    <td class="px-4 py-3">{{ $grupo->descripcion ?? '-' }}</td>
                                    <td class="px-4 py-3 text-gray-600">{{ $grupo->codigo }}</td>
                                    <td class="px-4 py-3">{{ $grupo->creador->name ?? 'N/A' }}</td>
                                    <td class="px-4 py-3 flex flex-wrap gap-2">
                                        <a href="{{ route('grupos.edit', $grupo) }}"
                                           class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-xs shadow-sm">
                                            Editar
                                        </a>
                                        <form action="{{ route('grupos.destroy', $grupo) }}" method="POST"
                                              onsubmit="return confirm('¿Seguro que deseas eliminar este grupo?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-xs shadow-sm">
                                                Eliminar
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-6 text-gray-500">No hay grupos registrados.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Paginación --}}
            <div class="mt-4">
                {{ $grupos->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
