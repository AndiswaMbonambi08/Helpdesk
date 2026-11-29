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
    <body class="font-sans antialiased bg-white text-gray-700">
        <div class="min-h-screen">
            <div class="hero-pattern relative">
                @include('layouts.navigation')

                @isset($header)
                    <header>
                        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 pb-24">
                            {{ $header }}
                        </div>
                    </header>
                @else
                    <div class="pb-16"></div>
                @endisset

                <div class="absolute bottom-0 inset-x-0 h-12 bg-white" style="border-radius: 50% 50% 0 0 / 100% 100% 0 0;"></div>
            </div>

            <main>
                {{ $slot }}
            </main>
        </div>
    </body>
</html>