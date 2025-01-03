<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title> Login </title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        <link rel="stylesheet" href="/assets/css/icons.css">
        <link rel="icon" href="/assets/img/favicon-32x32.png" class="rounded-full" type="image/x-icon" />

        <!-- Scripts -->
        @vite('resources/js/main.js')
        @vite('resources/js/app.js')
        @vite('resources/css/app.css')
        <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    </head>
    <body>
        <div class="font-sans text-gray-900 overflow-hidden antialiased">
            {{ $slot }}
        </div>
        <x-sweat-alert/>
        @stack('script')
    </body>
</html>
