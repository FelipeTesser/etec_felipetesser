<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Portal Acadêmico - Painel</title>

        <!-- Fonts & Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-[#f5f5f5] text-black">
        <div class="min-h-screen">
            <!-- Cabeçalho Dinâmico da View -->
            @if (isset($header))
                <header class="max-w-7xl mx-auto pt-6 px-4">
                    {{ $header }}
                </header>
            @endif

            <!-- Espaço do Conteúdo Principal (Dashboard) -->
            <main>
                {{ $slot }}
            </main>
        </div>
    </body>
</html>