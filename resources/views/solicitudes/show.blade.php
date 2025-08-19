<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Detalle de Solicitud
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 bg-white shadow p-6 rounded-lg space-y-2">
            <p><strong>Radicado:</strong> {{ $solicitud->numero_radicado }}</p>
            <p><strong>Remitente:</strong> {{ $solicitud->remitente }}</p>
            <p><strong>Contenido:</strong> {{ $solicitud->contenido }}</p>
            <p><strong>Estado:</strong> {{ $solicitud->estado?->nombre ?? 'Sin estado asignado' }}</p>
            <p><strong>Usuario:</strong> {{ $solicitud->usuario?->name ?? 'Sin usuario' }}</p>
            <p><strong>Ingreso:</strong> {{ $solicitud->fecha_ingreso }}</p>

            <p>
                <strong>Vencimiento:</strong> {{ $solicitud->fecha_vencimiento ?? '---' }}
                @if($solicitud->fecha_vencimiento)
                    @php
                        $dias = \Carbon\Carbon::now()->diffInDays(\Carbon\Carbon::parse($solicitud->fecha_vencimiento), false);
                    @endphp
                    <span class="block text-sm text-gray-600 mt-1">
                        @if($dias > 0)
                            Faltan {{ $dias }} día{{ $dias > 1 ? 's' : '' }} para el vencimiento
                        @elseif($dias === 0)
                            Vence hoy
                        @else
                            Venció hace {{ abs($dias) }} día{{ abs($dias) > 1 ? 's' : '' }}
                        @endif
                    </span>
                @endif
            </p>

            <a href="{{ route('solicitudes.index') }}" class="text-blue-600 mt-4 inline-block hover:underline">Volver</a>
        </div>
    </div>
</x-app-layout>
