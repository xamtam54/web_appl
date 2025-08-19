<x-app-layout>
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 py-6">

        {{-- Título --}}
        <h2 class="text-2xl font-bold mb-6 text-gray-800">
            Participación en el Chat de la Solicitud
        </h2>

        {{-- Información de la solicitud --}}
        <div class="bg-white rounded-xl shadow mb-6 p-6 border border-gray-200">
            <h5 class="text-xl font-semibold mb-2">
                Solicitud #{{ $solicitud->numero_radicado }}
            </h5>
            <p class="text-gray-700"><strong>Remitente:</strong> {{ $solicitud->remitente }}</p>
            <p class="text-gray-700"><strong>Asunto:</strong> {{ $solicitud->asunto ?? 'Sin asunto' }}</p>
            <p class="text-gray-700"><strong>Responsable:</strong> {{ $solicitud->usuario->name ?? 'N/A' }}</p>
        </div>

        {{-- Mensajes de éxito o error --}}
        @if(session('success'))
            <div class="mb-4 p-4 rounded-lg bg-green-100 text-green-800 border border-green-300">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-4 p-4 rounded-lg bg-red-100 text-red-800 border border-red-300">
                {{ session('error') }}
            </div>
        @endif

        {{-- Bloque de agregar participantes --}}
        <div x-data="{ tab: 'usuario' }" class="bg-white rounded-xl shadow border border-gray-200 mb-6">

            {{-- Barra de navegación --}}
            <div class="flex border-b border-gray-200">
                <button
                    @click="tab = 'usuario'"
                    :class="tab === 'usuario'
                        ? 'border-b-2 border-indigo-600 text-indigo-600 font-semibold'
                        : 'text-gray-600 hover:text-gray-800'"
                    class="flex-1 px-6 py-3 text-sm focus:outline-none">
                    Agregar Usuario
                </button>
                <button
                    @click="tab = 'grupo'"
                    :class="tab === 'grupo'
                        ? 'border-b-2 border-green-600 text-green-600 font-semibold'
                        : 'text-gray-600 hover:text-gray-800'"
                    class="flex-1 px-6 py-3 text-sm focus:outline-none">
                    Agregar Grupo
                </button>
            </div>

            {{-- Contenido dinámico --}}
            <div class="p-6">

                {{-- Formulario Usuario --}}
                <div x-show="tab === 'usuario'" x-cloak>
                    <form action="{{ route('participacion.store', $solicitud->id) }}" method="POST"
                          class="flex flex-col sm:flex-row gap-4">
                        @csrf
                        <div class="flex-1">
                            <label for="usuario_id" class="block text-sm font-medium text-gray-700 mb-1">Usuario</label>
                            <select name="usuario_id" id="usuario_id"
                                    class="w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500">
                                <option value="">-- Seleccionar Usuario --</option>
                                @foreach($usuarios as $usuario)
                                    <option value="{{ $usuario->id }}">{{ $usuario->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="flex items-end">
                            <button type="submit"
                                    class="w-full sm:w-auto bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700 transition">
                                Agregar Usuario
                            </button>
                        </div>
                    </form>
                </div>

                {{-- Formulario Grupo --}}
                <div x-show="tab === 'grupo'" x-cloak>
                    <form action="{{ route('participacion.store', $solicitud->id) }}" method="POST"
                          class="flex flex-col sm:flex-row gap-4">
                        @csrf
                        <div class="flex-1">
                            <label for="grupo_id" class="block text-sm font-medium text-gray-700 mb-1">Grupo</label>
                            <select name="grupo_id" id="grupo_id"
                                    class="w-full rounded-lg border-gray-300 focus:ring-green-500 focus:border-green-500">
                                <option value="">-- Seleccionar Grupo --</option>
                                @foreach($grupos as $grupo)
                                    <option value="{{ $grupo->id }}">{{ $grupo->nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="flex items-end">
                            <button type="submit"
                                    class="w-full sm:w-auto bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700 transition">
                                Agregar Grupo
                            </button>
                        </div>
                    </form>
                </div>

            </div>
        </div>

        {{-- Participaciones Actuales --}}
        <div x-data="{ tab: 'usuarios' }" class="bg-white rounded-xl shadow border border-gray-200 overflow-hidden">

            {{-- Encabezado con tabs --}}
            <div class="flex border-b border-gray-200 bg-gray-50">
                <button
                    @click="tab = 'usuarios'"
                    :class="tab === 'usuarios'
                        ? 'border-indigo-600 text-indigo-600 font-semibold'
                        : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                    class="flex-1 px-4 py-2 font-medium text-sm border-b-2 focus:outline-none">
                    Usuarios
                </button>
                <button
                    @click="tab = 'grupos'"
                    :class="tab === 'grupos'
                        ? 'border-green-600 text-green-600 font-semibold'
                        : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                    class="flex-1 px-4 py-2 font-medium text-sm border-b-2 focus:outline-none">
                    Grupos
                </button>
            </div>

            {{-- Contenido Usuarios --}}
            <div x-show="tab === 'usuarios'" x-cloak class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">#</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nombre</th>
                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @php $uIndex = 1; @endphp
                        @forelse($participaciones->whereNotNull('usuario_id') as $p)
                            <tr>
                                <td class="px-6 py-4 text-sm text-gray-700">{{ $uIndex++ }}</td>
                                <td class="px-6 py-4 text-sm text-gray-700">{{ $p->usuario->name }}</td>
                                <td class="px-6 py-4 text-center">
                                <form action="{{ route('participacion.destroy', [$solicitud->id, $p->id]) }}"
                                    method="POST"
                                    onsubmit="return confirm('¿Eliminar participación?')"
                                    class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="bg-red-500 hover:bg-red-600 text-white text-sm px-3 py-1 rounded-md">
                                        Eliminar
                                    </button>
                                </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-6 py-4 text-center text-gray-500">
                                    No hay usuarios registrados.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Contenido Grupos --}}
            <div x-show="tab === 'grupos'" x-cloak class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">#</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nombre</th>
                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @php $gIndex = 1; @endphp
                        @forelse($participaciones->whereNotNull('grupo_id') as $p)
                            <tr>
                                <td class="px-6 py-4 text-sm text-gray-700">{{ $gIndex++ }}</td>
                                <td class="px-6 py-4 text-sm text-gray-700">{{ $p->grupo->nombre }}</td>
                                <td class="px-6 py-4 text-center">
                                    <form action="{{ route('participacion.destroy', [$solicitud->id, $p->id]) }}" method="POST"
                                          onsubmit="return confirm('¿Eliminar esta participación?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="px-3 py-1 text-sm bg-red-600 text-white rounded-lg hover:bg-red-700 transition">
                                            Eliminar
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-6 py-4 text-center text-gray-500">
                                    No hay grupos registrados.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</x-app-layout>
