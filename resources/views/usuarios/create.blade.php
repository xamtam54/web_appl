<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Gestión de Usuarios
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div x-data="{ tab: 'manual' }" class="bg-white shadow-sm sm:rounded-lg p-6">

                <!-- Tabs -->
                <div class="flex border-b mb-6">
                    <button @click="tab='manual'" :class="tab==='manual' ? 'border-b-2 border-blue-600 text-blue-600' : 'text-gray-600'"
                        class="px-4 py-2 font-semibold focus:outline-none transition">
                        Crear Usuario Manual
                    </button>
                    <button @click="tab='bulk'" :class="tab==='bulk' ? 'border-b-2 border-blue-600 text-blue-600' : 'text-gray-600'"
                        class="px-4 py-2 font-semibold focus:outline-none transition">
                        Generar Usuarios Aleatorios
                    </button>
                </div>

                <!-- Errores -->
                @if ($errors->any())
                    <div class="mb-4 text-red-600">
                        <ul class="list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Formulario manual -->
                <div x-show="tab==='manual'" x-transition>
                    <form method="POST" action="{{ route('usuarios.store') }}" class="space-y-4">
                        @csrf

                        <div>
                            <x-input-label for="name" value="Nombre" />
                            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" required autofocus />
                        </div>

                        <div>
                            <x-input-label for="username" value="Usuario" />
                            <x-text-input id="username" class="block mt-1 w-full" type="text" name="username" required />
                        </div>

                        <div>
                            <x-input-label for="email" value="Correo electrónico (opcional)" />
                            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" />
                        </div>

                        <div>
                            <x-input-label for="password" value="Contraseña" />
                            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required />
                        </div>

                        <div>
                            <x-input-label for="password_confirmation" value="Confirmar Contraseña" />
                            <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password" name="password_confirmation" required />
                        </div>

                        <div>
                            <x-input-label for="role" value="Rol" />
                            <select id="role" name="role" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm">
                                @foreach ($roles as $role)
                                    <option value="{{ $role }}" @selected(strtolower($role) === 'usuario')>
                                        {{ $role }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="flex justify-end pt-4">
                            <a href="{{ route('usuarios.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded mr-2 hover:bg-gray-600">
                                Cancelar
                            </a>
                            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                                Crear Usuario
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Formulario masivo -->
                <div x-show="tab==='bulk'" x-transition>
                    <form method="POST" action="{{ route('usuarios.generate') }}">
                        @csrf
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-4">
                            <div>
                                <x-input-label for="cantidad" value="Cantidad de usuarios" />
                                <x-text-input id="cantidad" class="block mt-1 w-full" type="number" name="cantidad" value="5" min="1" max="100" required />
                            </div>

                            <div>
                                <x-input-label for="role_bulk" value="Rol para los usuarios" />
                                <select id="role_bulk" name="role" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm">
                                    @foreach ($roles as $role)
                                        <option value="{{ $role }}" @selected($role === 'Usuario')>{{ $role }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="flex justify-end">
                            <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                                Generar Usuarios y Descargar XLSX
                            </button>
                        </div>
                    </form>

                </div>

            </div>
        </div>
    </div>
</x-app-layout>
