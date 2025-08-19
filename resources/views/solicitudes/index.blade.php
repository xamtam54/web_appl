<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
            Solicitudes
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Mensaje de éxito --}}
            @if(session('success'))
                <div class="mb-4 font-medium text-sm text-green-600 bg-green-100 p-3 rounded shadow-sm">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Botón crear --}}
            <div class="flex justify-end mb-4">
                <a href="{{ route('solicitudes.create') }}"
                   class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg shadow text-sm font-medium transition">
                     Nueva Solicitud
                </a>
            </div>

            {{-- Filtros (colapsable en móvil) --}}
            <div x-data="{ open: false }" class="mb-4">
                <div class="flex items-center justify-between md:hidden mb-2">
                    <h3 class="text-sm font-medium text-gray-700">Filtros</h3>
                    <button @click="open = !open"
                            :aria-expanded="open.toString()"
                            class="text-sm px-3 py-1 rounded bg-gray-100 hover:bg-gray-200">
                        <span x-show="!open">Mostrar filtros</span>
                        <span x-show="open">Ocultar filtros</span>
                    </button>
                </div>

                <form method="GET"
                      :class="open ? 'block' : 'hidden'"
                      class="bg-white p-4 rounded-lg shadow-sm border border-gray-200 md:block">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <div>
                            <label class="text-sm font-medium text-gray-700">Estado:</label>
                            <select name="estado_id"
                                    class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
                                <option value="">Todos</option>
                                @foreach($estados as $estado)
                                    <option value="{{ $estado->id }}" @selected(request('estado_id') == $estado->id)>
                                        {{ $estado->nombre }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="text-sm font-medium text-gray-700">Creado por:</label>
                            <select name="usuario_id"
                                    class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
                                <option value="">Todos</option>
                                @foreach($usuarios as $usuario)
                                    <option value="{{ $usuario->id }}" @selected(request('usuario_id') == $usuario->id)>
                                        {{ $usuario->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="text-sm font-medium text-gray-700">Fecha Inicio:</label>
                            <input type="date" name="fecha_inicio" value="{{ request('fecha_inicio') }}"
                                   class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        </div>

                        <div>
                            <label class="text-sm font-medium text-gray-700">Fecha Fin:</label>
                            <input type="date" name="fecha_fin" value="{{ request('fecha_fin') }}"
                                   class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        </div>
                    </div>

                    <div class="mt-4 flex gap-2">
                        <button type="submit"
                                class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg shadow text-sm font-medium transition">
                            Filtrar
                        </button>
                        <a href="{{ route('solicitudes.index') }}" class="text-gray-600 underline text-sm">Limpiar</a>
                    </div>
                </form>
            </div>

            {{-- Tabla para md+ --}}
            <div class="bg-white shadow-sm rounded-lg overflow-hidden border border-gray-200">
                <div class="overflow-x-auto">
                    <table class="min-w-full table-auto hidden md:table">
                        <thead class="bg-gray-100 text-gray-700 text-sm uppercase tracking-wider">
                            <tr>
                                <th class="px-4 py-3 text-left">Radicado</th>
                                <th class="px-4 py-3 text-left">Creado por</th>
                                <th class="px-4 py-3 text-left">Estado</th>
                                <th class="px-4 py-3 text-left">Ingreso</th>
                                <th class="px-4 py-3 text-left">Vencimiento</th>
                                <th class="px-4 py-3 text-left">Acciones</th>
                            </tr>
                        </thead>

                        <tbody class="text-sm">
                            @forelse($solicitudes as $s)
                                @php
                                    // días restantes (puede ser negativo si ya venció)
                                    $diasRestantes = (int) \Carbon\Carbon::now()->diffInDays(
                                        \Carbon\Carbon::parse($s->fecha_vencimiento),
                                        false
                                    );

                                    // color para el texto de días
                                    if($diasRestantes < 0) {
                                        $colorDias = 'text-red-600';
                                    } elseif($diasRestantes <= 3) {
                                        $colorDias = 'text-red-600';
                                    } elseif($diasRestantes <= 7) {
                                        $colorDias = 'text-yellow-600';
                                    } else {
                                        $colorDias = 'text-green-600';
                                    }

                                    // badge estado
                                    $colorEstado = match($s->estado->nombre) {
                                        'Pendiente'   => 'bg-yellow-100 text-yellow-800 border-yellow-300',
                                        'Aprobada'    => 'bg-blue-100 text-blue-800 border-blue-300',
                                        'En ejecución'=> 'bg-purple-100 text-purple-800 border-purple-300',
                                        'Completada'  => 'bg-green-100 text-green-800 border-green-300',
                                        'Cancelada'   => 'bg-red-100 text-red-800 border-red-300',
                                        default       => 'bg-gray-100 text-gray-800 border-gray-300'
                                    };
                                @endphp

                                <tr class="border-b hover:bg-gray-50 transition">
                                    <td class="px-4 py-3 font-medium whitespace-nowrap">{{ $s->numero_radicado }}</td>

                                    <td class="px-4 py-3 whitespace-nowrap">{{ $s->usuario->name }}</td>

                                    <td class="px-4 py-3 whitespace-nowrap">
                                        <span class="px-3 py-1 rounded-full text-xs font-medium border {{ $colorEstado }}"
                                              title="{{ $s->estado->descripcion }}">
                                            {{ $s->estado->nombre }}
                                        </span>
                                    </td>

                                    <td class="px-4 py-3 whitespace-nowrap">
                                        {{ \Carbon\Carbon::parse($s->fecha_ingreso)->format('d/m/Y') }}
                                    </td>

                                    <td class="px-4 py-3 whitespace-nowrap">
                                        {{ \Carbon\Carbon::parse($s->fecha_vencimiento)->format('d/m/Y') }}
                                        <div class="text-xs font-semibold {{ $colorDias }}">
                                            @if($diasRestantes === 0)
                                                Vence hoy
                                            @elseif($diasRestantes > 0)
                                                Faltan {{ $diasRestantes }} día{{ $diasRestantes === 1 ? '' : 's' }}
                                            @else
                                                Vencida hace {{ abs($diasRestantes) }} día{{ abs($diasRestantes) === 1 ? '' : 's' }}
                                            @endif
                                        </div>
                                    </td>

                                    <td class="px-4 py-3 whitespace-nowrap">
                                        <div class="flex flex-wrap gap-2">
                                            <a href="{{ route('solicitudes.mensajes.index', $s->id) }}"
                                            class="inline-flex items-center gap-1 px-3 py-1.5 bg-blue-600 text-white text-sm font-medium rounded-md shadow-sm hover:bg-blue-700 transition">
                                                Mensajes
                                            </a>
                                            <a href="{{ route('participacion.index', $s->id) }}"
                                                class="flex-1 inline-flex justify-center items-center gap-1 bg-green-500 text-white text-sm font-medium px-3 py-1.5 rounded-md shadow-sm hover:bg-green-600 transition">
                                                Participación
                                            </a>
                                            <a href="{{ route('solicitudes.edit', $s) }}"
                                            class="inline-flex items-center gap-1 px-3 py-1.5 bg-yellow-500 text-white text-sm font-medium rounded-md shadow-sm hover:bg-yellow-600 transition">
                                                Editar
                                            </a>
                                            <form action="{{ route('solicitudes.destroy', $s) }}" method="POST"
                                                onsubmit="return confirm('¿Eliminar?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="inline-flex items-center gap-1 px-3 py-1.5 bg-red-500 text-white text-sm font-medium rounded-md shadow-sm hover:bg-red-600 transition">
                                                    Eliminar
                                                </button>
                                            </form>
                                        </div>
                                    </td>

                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-6 text-gray-500">No hay solicitudes.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    {{-- Cards para móvil (sm y xs) --}}
                    <div class="md:hidden p-4 space-y-4">
                        @forelse($solicitudes as $s)
                            @php
                                $diasRestantes = (int) \Carbon\Carbon::now()->diffInDays(
                                    \Carbon\Carbon::parse($s->fecha_vencimiento),
                                    false
                                );

                                if($diasRestantes < 0) {
                                    $colorDias = 'text-red-600';
                                } elseif($diasRestantes <= 3) {
                                    $colorDias = 'text-red-600';
                                } elseif($diasRestantes <= 7) {
                                    $colorDias = 'text-yellow-600';
                                } else {
                                    $colorDias = 'text-green-600';
                                }

                                $colorEstado = match($s->estado->nombre) {
                                    'Pendiente'   => 'bg-yellow-100 text-yellow-800 border-yellow-300',
                                    'Aprobada'    => 'bg-blue-100 text-blue-800 border-blue-300',
                                    'En ejecución'=> 'bg-purple-100 text-purple-800 border-purple-300',
                                    'Completada'  => 'bg-green-100 text-green-800 border-green-300',
                                    'Cancelada'   => 'bg-red-100 text-red-800 border-red-300',
                                    default       => 'bg-gray-100 text-gray-800 border-gray-300'
                                };
                            @endphp

                            <div class="bg-white rounded-lg shadow p-4 border border-gray-200">
                                <div class="flex justify-between items-start">
                                    <div>
                                        <div class="text-sm font-medium text-gray-700">Radicado</div>
                                        <div class="text-base font-semibold">{{ $s->numero_radicado }}</div>
                                    </div>

                                    <div class="text-right">
                                        <div class="text-sm font-medium text-gray-700">Creado por</div>
                                        <div class="text-sm">{{ $s->usuario->name }}</div>
                                    </div>
                                </div>

                                <div class="mt-3 grid grid-cols-2 gap-2 text-sm">
                                    <div>
                                        <div class="text-xs text-gray-500">Estado</div>
                                        <div class="mt-1">
                                            <span class="inline-block px-2 py-0.5 rounded-full text-xs font-medium border {{ $colorEstado }}"
                                                  title="{{ $s->estado->descripcion }}">
                                                {{ $s->estado->nombre }}
                                            </span>
                                        </div>
                                    </div>

                                    <div>
                                        <div class="text-xs text-gray-500">Ingreso</div>
                                        <div class="mt-1">{{ \Carbon\Carbon::parse($s->fecha_ingreso)->format('d/m/Y') }}</div>
                                    </div>

                                    <div>
                                        <div class="text-xs text-gray-500">Vencimiento</div>
                                        <div class="mt-1">
                                            {{ \Carbon\Carbon::parse($s->fecha_vencimiento)->format('d/m/Y') }}
                                            <div class="text-xs font-semibold {{ $colorDias }}">
                                                @if($diasRestantes === 0)
                                                    Vence hoy
                                                @elseif($diasRestantes > 0)
                                                    Faltan {{ $diasRestantes }} día{{ $diasRestantes === 1 ? '' : 's' }}
                                                @else
                                                    Vencida hace {{ abs($diasRestantes) }} día{{ abs($diasRestantes) === 1 ? '' : 's' }}
                                                @endif
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-span-2 mt-2">
                                        <div class="flex gap-2">
                                            <a href="{{ route('solicitudes.mensajes.index', $s->id) }}"
                                            class="flex-1 inline-flex justify-center items-center gap-1 bg-blue-500 text-white text-sm font-medium px-3 py-1.5 rounded-md shadow-sm hover:bg-blue-600 transition">
                                                Mensajes
                                            </a>
                                            <a href="{{ route('participacion.index', $s->id) }}"
                                            class="flex-1 inline-flex justify-center items-center gap-1 bg-green-500 text-white text-sm font-medium px-3 py-1.5 rounded-md shadow-sm hover:bg-green-600 transition">
                                                Participación
                                            </a>
                                            <a href="{{ route('solicitudes.edit', $s) }}"
                                            class="flex-1 inline-flex justify-center items-center gap-1 bg-yellow-500 text-white text-sm font-medium px-3 py-1.5 rounded-md shadow-sm hover:bg-yellow-600 transition">
                                                Editar
                                            </a>
                                            <form action="{{ route('solicitudes.destroy', $s) }}" method="POST"
                                                onsubmit="return confirm('¿Eliminar?')" class="flex-1">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="w-full inline-flex justify-center items-center gap-1 bg-red-500 text-white text-sm font-medium px-3 py-1.5 rounded-md shadow-sm hover:bg-red-600 transition">
                                                    Eliminar
                                                </button>
                                            </form>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        @empty
                            <div class="text-center py-6 text-gray-500">No hay solicitudes.</div>
                        @endforelse
                    </div>
                </div>
            </div>

            {{-- Paginación --}}
            <div class="mt-4">
                {{ $solicitudes->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
