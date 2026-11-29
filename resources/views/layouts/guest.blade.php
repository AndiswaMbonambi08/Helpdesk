<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Helpdesk') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=raleway:300,400,500,600,700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased text-gray-700">
        <div class="hero-pattern min-h-screen flex flex-col items-center justify-center px-4 py-10">
            <a href="/" class="text-white text-3xl tracking-wide">
                <span class="font-bold">Helpdesk</span> <span class="font-light">Support</span>
            </a>

            <div class="w-full sm:max-w-md mt-8 px-6 py-6 bg-white shadow-lg overflow-hidden rounded">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>