<aside
    class="fixed top-16 left-0 h-[calc(100vh-4rem)] bg-white border-r shadow-xl flex flex-col z-20
           transition-all duration-300 overflow-y-auto pt-8 sm:pt-10 lg:pt-4"
    :class="!sidebarVisible
        ? 'w-0 px-0 overflow-hidden'
        : (sidebarOpen ? 'w-64 px-6' : 'w-16 px-1')"
>
    <!-- Botón toggle interno para open -->
    <button
        @click="sidebarOpen = !sidebarOpen"
        class="absolute top-1/2 -left-2 transform -translate-y-1/2 p-2 rounded-full bg-white shadow-lg
               text-gray-700 hover:bg-gray-200 hover:scale-110 transition-transform duration-200
               focus:outline-none focus:ring-2 focus:ring-blue-400 lg:hidden"
        aria-label="Abrir menú"
    >
        <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none"
             viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round"
                  :d="sidebarOpen ? 'M15 19l-7-7 7-7' : 'M9 5l7 7-7 7'" />
        </svg>
    </button>


    <!-- Título con más separación -->
    <div class="text-blue-900 font-semibold text-lg sm:text-xl text-center mb-8 pt-4 lg:pt-8"
         x-show="sidebarOpen" x-transition>
        Sistema Integral de Gestión de Solicitudes
    </div>

    <!-- Menú con más aire en pantallas grandes -->
    <nav class="flex flex-col gap-2 text-gray-800 pb-4">
        <a href="{{ route('solicitudes.index') }}"
           class="flex items-center justify-center sm:justify-start gap-3 px-2 sm:px-4 py-2 rounded-lg text-base
                  hover:bg-blue-100 hover:text-blue-900 transition-all
                  {{ request()->routeIs('solicitudes.index') ? 'bg-blue-100 text-blue-900' : '' }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 8.511c.884.284 1.5 1.128 1.5 2.097v4.286c0 1.136-.847 2.1-1.98 2.193-.34.027-.68.052-1.02.072v3.091l-3-3c-1.354 0-2.694-.055-4.02-.163a2.115 2.115 0 0 1-.825-.242m9.345-8.334a2.126 2.126 0 0 0-.476-.095 48.64 48.64 0 0 0-8.048 0c-1.131.094-1.976 1.057-1.976 2.192v4.286c0 .837.46 1.58 1.155 1.951m9.345-8.334V6.637c0-1.621-1.152-3.026-2.76-3.235A48.455 48.455 0 0 0 11.25 3c-2.115 0-4.198.137-6.24.402-1.608.209-2.76 1.614-2.76 3.235v6.226c0 1.621 1.152 3.026 2.76 3.235.577.075 1.157.14 1.74.194V21l4.155-4.155" />
            </svg>
            <span x-show="sidebarOpen" x-transition>Solicitudes</span>
        </a>

        <a href="{{ route('grupos.misgrupos') }}"
           class="flex items-center justify-center sm:justify-start gap-3 px-2 sm:px-4 py-2 rounded-lg text-base
                  hover:bg-blue-100 hover:text-blue-700 transition-all
                  {{ request()->routeIs('grupos.misgrupos') ? 'bg-blue-100 text-blue-900' : '' }}">
            <svg xmlns="http://www.w3.org/2000/svg"
                 class="w-6 h-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72
                         m.94 3.198.001.031c0 .225-.012.447-.037.666
                         A11.944 11.944 0 0 1 12 21
                         c-2.17 0-4.207-.576-5.963-1.584
                         A6.062 6.062 0 0 1 6 18.719
                         m12 0a5.971 5.971 0 0 0-.941-3.197
                         m0 0A5.995 5.995 0 0 0 12 12.75
                         a5.995 5.995 0 0 0-5.058 2.772
                         m0 0a3 3 0 0 0-4.681 2.72
                         8.986 8.986 0 0 0 3.74.477
                         m.94-3.197a5.971 5.971 0 0 0-.94 3.197
                         M15 6.75a3 3 0 1 1-6 0
                         3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0
                         2.25 2.25 0 0 1 4.5 0Zm-13.5 0
                         a2.25 2.25 0 1 1-4.5 0
                         2.25 2.25 0 0 1 4.5 0Z" />
            </svg>

            <span x-show="sidebarOpen" x-transition>Grupos</span>
        </a>

        <a href="{{ route('solicitudes.estadisticas') }}"
           class="flex items-center justify-center sm:justify-start gap-3 px-2 sm:px-4 py-2 rounded-lg text-base
                  hover:bg-blue-100 hover:text-blue-900 transition-all
                  {{ request()->routeIs('solicitudes.estadisticas') ? 'bg-blue-100 text-blue-900' : '' }}">
            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" stroke-width="2"
                 viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M9 17v-6m4 6V7m4 10v-3M3 3v18h18" />
            </svg>
            <span x-show="sidebarOpen" x-transition>Reportes</span>
        </a>
    </nav>
</aside>
