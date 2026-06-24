<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Portal Acadêmico ETEC</title>

        <!-- Fonts & Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-[#f5f5f5] min-h-screen flex items-center justify-center p-4 antialiased text-black">
        <!-- Caixa Brutalista Centralizada: Branca com Sombra Vermelha Sólida -->
        <div class="w-full max-w-md bg-white border-4 border-black shadow-[8px_8px_0px_0px_rgba(220,38,38,1)] overflow-hidden rounded-none">
            {{ $slot }}
        </div>
    </body>
</html>