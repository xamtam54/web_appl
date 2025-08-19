<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased"
  x-data="{
        sidebarVisible: false,
        sidebarOpen: window.innerWidth >= 1024,
        init() {
            window.addEventListener('resize', () => {
                if (window.innerWidth >= 1024) {
                    // En pantallas grandes, sidebar siempre visible
                    this.sidebarVisible = true
                } else {
                    // En pantallas pequeñas, dependerá del botón
                    this.sidebarVisible = false
                }
            });

            // Al cargar, fijar estado inicial
            if (window.innerWidth >= 1024) {
                this.sidebarVisible = true
            }
        }
    }"
  @resize.window="sidebarOpen = window.innerWidth >= 1024"
>


        <!-- Header -->
        @include('layouts.navigation')

        <!-- Sidebar -->
        @include('layouts.sidebar')

        <!-- Contenido -->
        <div class="pt-16 transition-all duration-300"
            :class="sidebarVisible
                    ? (sidebarOpen && window.innerWidth >= 640 ? 'ml-64' : 'ml-16')
                    : 'ml-0'">
            @isset($header)
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <main class="p-4">
                {{ $slot }}
            </main>
        </div>

    </div>
</body>
</html>
