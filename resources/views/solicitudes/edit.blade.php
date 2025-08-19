<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Editar Solicitud
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto bg-white shadow-md rounded px-8 pt-6 pb-8">
            <form method="POST" action="{{ route('solicitudes.update', $solicitud) }}">
                @csrf
                @method('PUT')

                {{-- Número de Radicado --}}
                <div class="mb-4">
                    <label for="numero_radicado" class="block text-gray-700 font-bold mb-2">Número de Radicado</label>
                    <input type="text" name="numero_radicado" id="numero_radicado" class="form-input w-full" value="{{ old('numero_radicado', $solicitud->numero_radicado) }}" required>
                </div>

                {{-- Remitente --}}
                <div class="mb-4">
                    <label for="remitente" class="block text-gray-700 font-bold mb-2">Remitente</label>
                    <input type="text" name="remitente" id="remitente" class="form-input w-full" value="{{ old('remitente', $solicitud->remitente) }}" required>
                </div>

                {{-- Asunto y Contenido --}}
                <div class="mb-4">
                    <label for="asunto" class="block text-gray-700 font-bold mb-2">Asunto</label>
                    <textarea name="asunto" id="asunto" class="form-input w-full">{{ old('asunto', $solicitud->asunto) }}</textarea>
                </div>

                <div class="mb-4">
                    <label for="contenido" class="block text-gray-700 font-bold mb-2">Contenido</label>
                    <textarea name="contenido" id="contenido" class="form-input w-full">{{ old('contenido', $solicitud->contenido) }}</textarea>
                </div>

                {{-- Tipo de Solicitud --}}
                <div class="mb-4">
                    <label for="tipo_solicitud_id" class="block text-gray-700 font-bold mb-2">Tipo de Solicitud</label>
                    <select name="tipo_solicitud_id" class="form-select w-full" required>
                        @foreach(App\Models\TipoSolicitud::all() as $tipo)
                            <option value="{{ $tipo->id }}" @selected($solicitud->tipo_solicitud_id == $tipo->id)>{{ $tipo->nombre }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Medio de Recepción --}}
                <div class="mb-4">
                    <label for="medio_recepcion_id" class="block text-gray-700 font-bold mb-2">Medio de Recepción</label>
                    <select name="medio_recepcion_id" class="form-select w-full" required>
                        @foreach(App\Models\MedioRecepcion::all() as $medio)
                            <option value="{{ $medio->id }}" @selected($solicitud->medio_recepcion_id == $medio->id)>{{ $medio->nombre }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Estado --}}
                <div class="mb-4">
                    <label for="estado_id" class="block text-gray-700 font-bold mb-2">Estado</label>
                    <select name="estado_id" class="form-select w-full" required>
                        @foreach(App\Models\EstadoSolicitud::all() as $estado)
                            <option value="{{ $estado->id }}" @selected($solicitud->estado_id == $estado->id)>{{ $estado->nombre }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex justify-end">
                    <a href="{{ route('solicitudes.index') }}" class="text-gray-600 mr-4">Cancelar</a>
                    <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded">Actualizar</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
