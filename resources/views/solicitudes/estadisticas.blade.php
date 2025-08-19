<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
            Estadísticas de Solicitudes
        </h2>

    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto space-y-10 px-4 sm:px-6 lg:px-8">

            {{-- Filtros --}}
            <div class="bg-white border border-gray-200 shadow rounded-lg p-6">
                <h3 class="text-xl font-bold text-gray-700 mb-6">Filtros de Búsqueda</h3>
                <form method="GET" action="{{ route('solicitudes.estadisticas') }}">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                        <div>
                            <label class="block text-sm font-semibold text-gray-600 mb-1">Desde</label>
                            <input type="date" name="desde" value="{{ request('desde') }}"
                                   class="w-full rounded-lg border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-600 mb-1">Hasta</label>
                            <input type="date" name="hasta" value="{{ request('hasta') }}"
                                   class="w-full rounded-lg border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-600 mb-1">Grupo</label>
                            <select name="grupo_id"
                                    class="w-full rounded-lg border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
                                <option value="">Todos</option>
                                @foreach($grupos as $grupo)
                                    <option value="{{ $grupo->id }}" @selected(request('grupo_id') == $grupo->id)>
                                        {{ $grupo->nombre }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-600 mb-1">Usuario</label>
                            <select name="usuario_id"
                                    class="w-full rounded-lg border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
                                <option value="">Todos</option>
                                @foreach($usuarios as $usuario)
                                    <option value="{{ $usuario->id }}" @selected(request('usuario_id') == $usuario->id)>
                                        {{ $usuario->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="flex flex-col sm:flex-row justify-end gap-3 mt-6">
                        <button type="submit"
                                class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg transition">
                            Aplicar Filtros
                        </button>
                    </div>
                </form>
            </div>

            {{-- Exportar --}}
            <div class="flex flex-col sm:flex-row justify-end gap-3">
                <a href="{{ route('solicitudes.export.csv', request()->query()) }}"
                   class="px-5 py-2 bg-green-600 hover:bg-green-700 text-white font-semibold rounded-lg transition text-center">
                    Exportar CSV
                </a>
                <a href="{{ route('solicitudes.export.excel', request()->query()) }}"
                   class="px-5 py-2 bg-yellow-500 hover:bg-yellow-600 text-white font-semibold rounded-lg transition text-center">
                    Exportar Excel
                </a>
            </div>

            {{-- Gráficas Responsivas --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                @php
                    $graficas = [
                        ['id' => 'chartEstado', 'titulo' => 'Por Estado', 'datos' => $porEstado],
                        ['id' => 'chartGrupo', 'titulo' => 'Por Grupo', 'datos' => $porGrupo],
                        ['id' => 'chartUsuario', 'titulo' => 'Por Usuario', 'datos' => $porUsuario],
                        ['id' => 'chartMes', 'titulo' => 'Por Mes', 'datos' => $porMes],
                    ];
                @endphp

                @foreach ($graficas as $grafica)
                    <div class="bg-white p-6 rounded-lg shadow border border-gray-100 hover:shadow-lg transition">
                        <h4 class="text-center text-lg font-semibold text-gray-800 mb-6">{{ $grafica['titulo'] }}</h4>
                        @if(count($grafica['datos']))
                            <div class="relative w-full h-[240px]">
                                <canvas id="{{ $grafica['id'] }}" class="absolute inset-0 w-full h-full"></canvas>
                            </div>
                        @else
                            <p class="text-center text-gray-500">No hay datos para mostrar.</p>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Chart.js --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const chartData = {
            estado: @json($porEstado),
            grupo: @json($porGrupo),
            usuario: @json($porUsuario),
            mes: @json($porMes),
        };

        const colores = [
            'rgba(59, 130, 246, 0.7)',
            'rgba(34, 197, 94, 0.7)',
            'rgba(245, 158, 11, 0.7)',
            'rgba(239, 68, 68, 0.7)',
            'rgba(139, 92, 246, 0.7)',
            'rgba(14, 165, 233, 0.7)',
            'rgba(250, 204, 21, 0.7)',
            'rgba(52, 211, 153, 0.7)',
        ];

        const makeChart = (ctxId, labels, data, label) => {
            const canvas = document.getElementById(ctxId);
            if (!canvas) return;

            new Chart(canvas.getContext('2d'), {
                type: 'bar',
                data: {
                    labels,
                    datasets: [{
                        label,
                        data,
                        backgroundColor: colores.slice(0, labels.length),
                        borderColor: colores.slice(0, labels.length).map(c => c.replace('0.7', '1')),
                        borderWidth: 1,
                        borderRadius: 6,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#1f2937',
                            titleColor: '#fff',
                            bodyColor: '#fff',
                            cornerRadius: 6,
                            padding: 10,
                            displayColors: false
                        }
                    },
                    scales: {
                        x: {
                            ticks: { color: '#374151', font: { size: 13, weight: '500' } },
                            grid: { display: false }
                        },
                        y: {
                            beginAtZero: true,
                            ticks: { stepSize: 1, color: '#6b7280', font: { size: 12 } },
                            grid: { borderDash: [5, 5] }
                        }
                    }
                }
            });
        };

        makeChart('chartEstado', Object.keys(chartData.estado), Object.values(chartData.estado), 'Por Estado');
        makeChart('chartGrupo', Object.keys(chartData.grupo), Object.values(chartData.grupo), 'Por Grupo');
        makeChart('chartUsuario', Object.keys(chartData.usuario), Object.values(chartData.usuario), 'Por Usuario');
        makeChart('chartMes', Object.keys(chartData.mes), Object.values(chartData.mes), 'Por Mes');
    </script>
</x-app-layout>
