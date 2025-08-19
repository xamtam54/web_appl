<x-app-layout>
<div class="flex flex-col lg:flex-row h-screen">

    <!-- Chat principal -->
    <div class="flex-1 flex flex-col bg-gray-50 order-2 lg:order-1">

        <!-- Header -->
        <div class="bg-white shadow px-4 sm:px-6 py-4 flex flex-wrap justify-between items-center border-b">
            <h1 class="text-base sm:text-lg md:text-xl font-bold text-gray-800">
                Chat de Solicitud <span class="text-blue-600">#{{ $solicitud->numero_radicado }}</span>
            </h1>
            <span class="text-gray-500 text-xs sm:text-sm mt-1 sm:mt-0">
                {{ $solicitud->remitente }} |
                Estado: <span class="font-medium">{{ $solicitud->estado->nombre ?? 'N/A' }}</span>
            </span>
        </div>

        <!-- Lista de mensajes -->
        <div class="flex-1 overflow-y-auto p-4 sm:p-6 space-y-4 pb-32" id="chatContainer">
            @forelse($solicitud->mensajes as $mensaje)
                @php
                    $esPropio = $mensaje->remitente_id == auth()->id();
                @endphp

                <div class="flex {{ $esPropio ? 'justify-end' : 'justify-start' }}">
                    <div class="relative max-w-full sm:max-w-lg p-4 rounded-2xl shadow-sm
                        {{ $esPropio ? 'bg-blue-500 text-white rounded-br-sm' : 'bg-white border text-gray-800 rounded-bl-sm' }}
                        transition transform hover:scale-[1.01]">

                        <!-- Nombre -->
                        <div class="text-xs sm:text-sm font-semibold mb-1 flex items-center gap-1">
                            {{ $mensaje->remitente->name ?? 'Usuario eliminado' }}
                            @if($mensaje->destacado)
                                <span class="text-yellow-400">★</span>
                            @endif
                        </div>

                        <!-- Texto -->
                        @if($mensaje->contenido)
                            <p class="leading-relaxed text-sm whitespace-pre-line">{{ $mensaje->contenido }}</p>
                        @endif

                        <!-- Documentos -->
                        @if($mensaje->documentos->isNotEmpty())
                            <div class="mt-3 space-y-2">
                                @foreach($mensaje->documentos as $doc)
                                    <a href="{{ asset($doc->ruta) }}" target="_blank"
                                       class="flex items-center gap-2 bg-gray-100 hover:bg-gray-200 px-3 py-2 rounded-md text-blue-600 text-xs sm:text-sm transition">
                                        📄 <span class="truncate">{{ $doc->nombre }}</span>
                                        <span class="ml-auto text-gray-500 text-[10px]">{{ number_format($doc->tamano_mb,2) }} MB</span>
                                    </a>
                                @endforeach
                            </div>
                        @endif

                        <!-- Fecha y hora -->
                        <span class="block text-[10px] sm:text-[11px] mt-2 opacity-70 text-right">
                            {{ $mensaje->created_at->format('d/m/Y H:i') }} • {{ $mensaje->created_at->diffForHumans() }}
                        </span>
                    </div>
                </div>
            @empty
                <p class="text-center text-gray-500">No hay mensajes aún.</p>
            @endforelse
        </div>

        <!-- Formulario -->
        <div class="sticky bottom-0 bg-white border-t shadow-lg p-3 sm:p-4 z-20">
            <form action="{{ route('solicitudes.mensajes.store', $solicitud->id) }}"
                  method="POST"
                  enctype="multipart/form-data"
                  class="flex flex-wrap items-center gap-2">
                @csrf

                <input type="text" name="contenido"
                       class="flex-1 border rounded-lg px-3 sm:px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-300 text-xs sm:text-sm"
                       placeholder="Escribe un mensaje o adjunta archivos...">

                <input type="file" name="documentos[]" id="fileInput" class="hidden" multiple>
                <label for="fileInput"
                       class="cursor-pointer bg-gray-200 hover:bg-gray-300 px-3 py-2 rounded-lg text-gray-700 transition text-xs sm:text-sm">
                    📎 Adjuntar
                </label>

                <button type="submit"
                        class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg shadow-sm transition text-xs sm:text-sm">
                    Enviar
                </button>
            </form>

            <div id="filePreview" class="flex flex-wrap gap-2 text-xs text-gray-600 mt-2"></div>
        </div>
    </div>

    <!-- Sidebar -->
    <div class="w-full lg:w-72 bg-white border-t lg:border-t-0 lg:border-l flex flex-col shadow-md order-1 lg:order-2">

        <!-- Info -->
        <div class="p-4 border-b bg-gray-50">
            <h2 class="font-bold text-base text-gray-800 mb-2">Solicitud #{{ $solicitud->numero_radicado }}</h2>
            <p class="text-xs sm:text-sm text-gray-700"><span class="font-semibold">Asunto:</span> {{ $solicitud->asunto }}</p>
            <p class="text-xs sm:text-sm text-gray-700"><span class="font-semibold">Creada por:</span> {{ $solicitud->usuario->name }}</p>
            <p class="text-xs sm:text-sm text-gray-700"><span class="font-semibold">Estado:</span> {{ $solicitud->estado->nombre }}</p>

            @php
                $diff = intval(now()->diffInDays($solicitud->fecha_vencimiento, false));
                $color = $diff < 0
                    ? 'text-red-500'
                    : ($diff <= 3 ? 'text-yellow-500' : 'text-green-600');
            @endphp

            <p class="text-xs mt-1 font-medium {{ $color }}">
                @if($diff === 0)
                    Vence hoy
                @elseif($diff < 0)
                    Vencida hace {{ abs($diff) }} días
                @else
                    Faltan {{ $diff }} días
                @endif
            </p>
        </div>

        <!-- Documentos solicitud -->
        <div class="p-4 border-b">
            <h3 class="font-semibold text-gray-800 mb-2 text-sm">📂 Documentos de la Solicitud</h3>
            <div class="space-y-2 max-h-40 overflow-y-auto">
                @forelse($solicitud->documentos as $doc)
                    <div class="p-2 border rounded-md flex items-center gap-2 hover:bg-gray-50 transition">
                        📄
                        <a href="{{ asset($doc->ruta) }}" target="_blank" class="truncate text-blue-600 hover:underline text-xs sm:text-sm">
                            {{ $doc->nombre }}
                        </a>
                        <span class="ml-auto text-[10px] text-gray-500">{{ number_format($doc->tamano_mb,2) }} MB</span>
                    </div>
                @empty
                    <p class="text-gray-500 text-xs">No hay documentos directos.</p>
                @endforelse
            </div>
        </div>

        <!-- Documentos mensajes -->
        <div class="p-4 flex-1 overflow-y-auto">
            <h3 class="font-semibold text-gray-800 mb-2 text-sm">📎 Documentos de Mensajes</h3>
            <div class="space-y-2">
                @forelse($solicitud->mensajes->flatMap->documentos as $doc)
                    <div class="p-2 border rounded-md flex items-center gap-2 hover:bg-gray-50 transition">
                        📄
                        <a href="{{ asset($doc->ruta) }}" target="_blank" class="truncate text-blue-600 hover:underline text-xs sm:text-sm">
                            {{ $doc->nombre }}
                        </a>
                        <span class="ml-auto text-[10px] text-gray-500">{{ number_format($doc->tamano_mb,2) }} MB</span>
                    </div>
                @empty
                    <p class="text-gray-500 text-xs">No hay documentos en los mensajes.</p>
                @endforelse
            </div>
        </div>

    </div>
</div>

<script>
document.getElementById('fileInput').addEventListener('change', function () {
    const preview = document.getElementById('filePreview');
    preview.innerHTML = '';
    Array.from(this.files).forEach(file => {
        const div = document.createElement('div');
        div.classList.add('bg-gray-100','px-2','py-1','rounded');
        div.textContent = `📄 ${file.name}`;
        preview.appendChild(div);
    });
});

const chat = document.getElementById('chatContainer');
chat.scrollTop = chat.scrollHeight;
</script>
</x-app-layout>
