<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-2xl font-bold text-gray-800">
                Participantes de: {{ $grupo->nombre }}
            </h2>
            <a href="{{ route('grupos.misgrupos') }}"
               class="inline-flex items-center px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 rounded-md text-sm font-medium">
                ← Regresar
            </a>
        </div>
    </x-slot>

    <div class="max-w-4xl mx-auto mt-6 space-y-6">
        {{-- Mensaje de éxito --}}
        @if(session('success'))
            <div class="p-3 bg-green-100 text-green-800 rounded">
                {{ session('success') }}
            </div>
        @endif

        {{-- Lista de participantes --}}
        <div class="bg-white shadow rounded-lg p-4">
            <h3 class="text-lg font-semibold mb-3">Participantes actuales</h3>
            @if($participantes->count())
                <ul class="list-disc list-inside space-y-1">
                    @foreach($participantes as $user)
                        <li>{{ $user->name }} ({{ $user->email }})</li>
                    @endforeach
                </ul>
            @else
                <p class="text-gray-500">No hay participantes en este grupo.</p>
            @endif
        </div>

        {{-- Formulario para agregar nuevo --}}
        <div class="bg-white shadow rounded-lg p-4">
            <h3 class="text-lg font-semibold mb-3">Agregar participante</h3>
            <form method="POST" action="{{ route('grupos.agregarParticipante', $grupo->id) }}">
                @csrf
                <div class="flex space-x-3">
                    <select name="usuario_id" class="border-gray-300 rounded-md shadow-sm w-full">
                        <option value="">Seleccione un usuario</option>
                        @foreach($usuariosDisponibles as $user)
                            <option value="{{ $user->id }}">{{ $user->name }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                        Agregar
                    </button>
                </div>
                @error('usuario_id')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </form>
        </div>
    </div>
</x-app-layout>
