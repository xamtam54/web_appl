<x-app-layout>
    <div class="max-w-2xl mx-auto py-8">
        <h1 class="text-2xl font-bold text-gray-800 mb-6">Editar Grupo</h1>

        <form action="{{ route('grupos.update', $grupo) }}" method="POST" class="bg-white shadow rounded-lg p-6 space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-medium text-gray-700">Nombre del Grupo</label>
                <input type="text" name="nombre" value="{{ old('nombre', $grupo->nombre) }}"
                       class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500" required>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Descripción</label>
                <textarea name="descripcion" rows="3" class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">{{ old('descripcion', $grupo->descripcion) }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Contraseña (opcional)</label>
                <input type="text" name="contrasena" value="{{ old('contrasena', $grupo->contrasena) }}"
                       class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
            </div>

            <div class="flex justify-end gap-3">
                <a href="{{ route('grupos.index') }}" class="px-4 py-2 bg-gray-200 rounded-lg hover:bg-gray-300">Cancelar</a>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Actualizar</button>
            </div>
        </form>
    </div>
</x-app-layout>
