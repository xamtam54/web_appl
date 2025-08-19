<nav x-data="{ open: false }" class="fixed top-0 left-0 right-0 bg-white border-b border-gray-200 z-30 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">

        <!-- Logo (solo visible en pantallas grandes, >= sm) -->
        <div class="hidden sm:flex items-center">
            <a href="{{ route('dashboard') }}" class="flex items-center">
                <x-application-logo class="block h-9 w-auto fill-current text-gray-800" />
            </a>
        </div>

        <!-- Botón para mostrar/ocultar la sidebar (solo visible en pantallas pequeñas, < sm) -->
        <div class="flex sm:hidden items-center">
            <button @click="sidebarVisible = !sidebarVisible"
                class="p-2 rounded-md text-gray-600 hover:text-gray-900 hover:bg-gray-100 focus:outline-none">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        </div>


            <!-- Botón hamburguesa en móviles -->
            <div class="flex items-center sm:hidden">
                <button @click="open = !open" class="p-2 rounded-md text-gray-600 hover:text-gray-900 hover:bg-gray-100 focus:outline-none">
                    <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path x-show="!open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17.982 18.725A7.488 7.488 0 0 0 12 15.75a7.488 7.488 0 0 0-5.982 2.975m11.963 0a9 9 0 1 0-11.963 0m11.963 0A8.966 8.966 0 0 1 12 21a8.966 8.966 0 0 1-5.982-2.275M15 9.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                        <path x-show="open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>





            <!-- Usuario (versión escritorio) -->
            <div class="hidden sm:flex sm:items-center">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 rounded-md text-gray-600 bg-white hover:text-gray-900">
                            <div>{{ Auth::user()->name }}</div>
                            <svg class="ml-1 h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0
                                    111.414 1.414l-4 4a1 1 0
                                    01-1.414 0l-4-4a1 1
                                    0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        @role('Administrador')
                            <x-dropdown-link :href="route('usuarios.index')">{{ __('Usuarios') }}</x-dropdown-link>
                        @endrole
                        @hasanyrole('Gestor|Administrador')
                            <x-dropdown-link :href="route('grupos.index')">{{ __('Grupos') }}</x-dropdown-link>
                        @endhasanyrole
                        <hr class="my-1" />
                        <x-dropdown-link :href="route('profile.edit')">{{ __('Perfil') }}</x-dropdown-link>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link href="#" onclick="event.preventDefault(); this.closest('form').submit();">
                                {{ __('Cerrar sesión') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>
        </div>
    </div>

    <!-- Menú móvil -->
    <div x-show="open" class="sm:hidden bg-white border-t border-gray-200">
        <div class="px-4 py-3 space-y-2">
            @role('Administrador')
                <a href="{{ route('usuarios.index') }}" class="block px-3 py-2 rounded-md text-gray-700 hover:bg-gray-100">Usuarios</a>
            @endrole
            @hasanyrole('Gestor|Administrador')
                <a href="{{ route('grupos.index') }}" class="block px-3 py-2 rounded-md text-gray-700 hover:bg-gray-100">Grupos</a>
            @endhasanyrole
            <a href="{{ route('profile.edit') }}" class="block px-3 py-2 rounded-md text-gray-700 hover:bg-gray-100">Perfil</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full text-left px-3 py-2 rounded-md text-gray-700 hover:bg-gray-100">
                    Cerrar sesión
                </button>
            </form>
        </div>
    </div>
</nav>
