<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Mis Grupos
        </h2>
    </x-slot>

    <div class="py-6 max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

        {{-- Grupos creados por mí --}}
        <div>
            <h3 class="text-lg font-bold text-gray-700 mb-3">Grupos creados por mí</h3>
            @if($gruposCreados->isEmpty())
                <p class="text-gray-500">No has creado ningún grupo.</p>
            @else
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    @foreach($gruposCreados as $grupo)
                        <a href="{{ route('grupos.participantes', $grupo) }}"
                        class="block p-4 bg-white rounded-lg shadow hover:shadow-md transition cursor-pointer">
                            <h4 class="font-semibold text-blue-600">{{ $grupo->nombre }}</h4>
                            <p class="text-sm text-gray-600">{{ $grupo->descripcion ?? 'Sin descripción' }}</p>
                            <span class="text-xs text-gray-400">Código: {{ $grupo->codigo }}</span>
                        </a>
                    @endforeach

                </div>
            @endif
        </div>

        {{-- Grupos donde soy administrador --}}
        <div>
            <h3 class="text-lg font-bold text-gray-700 mb-3">Grupos donde soy administrador</h3>
            @if($gruposAdministrador->isEmpty())
                <p class="text-gray-500">No administras ningún grupo.</p>
            @else
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    @foreach($gruposAdministrador as $grupo)
                        <a href="{{ route('grupos.participantes', $grupo) }}"
                        class="block p-4 bg-white rounded-lg shadow hover:shadow-md transition cursor-pointer">
                            <h4 class="font-semibold text-green-600">{{ $grupo->nombre }}</h4>
                            <p class="text-sm text-gray-600">{{ $grupo->descripcion ?? 'Sin descripción' }}</p>
                            <span class="text-xs text-gray-400">Código: {{ $grupo->codigo }}</span>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Grupos donde participo --}}
        <div>
            <h3 class="text-lg font-bold text-gray-700 mb-3">Grupos donde participo</h3>
            @if($gruposParticipante->isEmpty())
                <p class="text-gray-500">No participas en ningún grupo.</p>
            @else
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    @foreach($gruposParticipante as $grupo)
                        <a href="{{ route('grupos.participantes', $grupo) }}"
                        class="block p-4 bg-white rounded-lg shadow hover:shadow-md transition cursor-pointer">
                            <h4 class="font-semibold text-purple-600">{{ $grupo->nombre }}</h4>
                            <p class="text-sm text-gray-600">{{ $grupo->descripcion ?? 'Sin descripción' }}</p>
                            <span class="text-xs text-gray-400">Código: {{ $grupo->codigo }}</span>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>

    </div>
</x-app-layout>
