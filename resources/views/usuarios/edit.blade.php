<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Editar Usuario') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow sm:rounded-lg p-6">

                @if($errors->any())
                    <div class="mb-4 bg-red-100 text-red-700 p-2 rounded">
                        <ul class="list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('usuarios.update', $usuario) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label class="block text-sm font-medium">Nombre</label>
                        <input type="text" name="name" value="{{ old('name', $usuario->name) }}"
                               class="border rounded w-full px-3 py-2" required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium">Username</label>
                        <input type="text" name="username" value="{{ old('username', $usuario->username) }}"
                               class="border rounded w-full px-3 py-2" required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium">Email (opcional)</label>
                        <input type="email" name="email" value="{{ old('email', $usuario->email) }}"
                               class="border rounded w-full px-3 py-2">
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium">Contraseña (opcional)</label>
                        <input type="password" name="password" class="border rounded w-full px-3 py-2">
                        <p class="text-xs text-gray-500 mt-1">Deja en blanco para no cambiarla.</p>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium">Confirmar Contraseña</label>
                        <input type="password" name="password_confirmation" class="border rounded w-full px-3 py-2">
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium">Rol</label>
                        <select name="role" class="border rounded w-full px-3 py-2" required>
                            @foreach($roles as $rol)
                                <option value="{{ $rol }}"
                                    {{ $usuario->roles->pluck('name')->contains($rol) ? 'selected' : '' }}>
                                    {{ $rol }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex justify-end gap-2">
                        <a href="{{ route('usuarios.index') }}"
                           class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">Cancelar</a>
                        <button type="submit"
                                class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">Actualizar</button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</x-app-layout>
