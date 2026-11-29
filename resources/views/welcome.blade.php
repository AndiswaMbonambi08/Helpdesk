<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Helpdesk') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=raleway:300,400,500,600,700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-white text-gray-700">
        <div class="hero-pattern relative">
            <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between text-white">
                <a href="/" class="text-xl tracking-wide">
                    <span class="font-bold">Helpdesk</span> <span class="font-light">Support</span>
                </a>

                <div class="flex items-center gap-6 text-sm font-medium">
                    @auth
                        <a href="{{ route('dashboard') }}" class="border border-white/80 px-4 py-2 rounded hover:bg-white/10">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="hover:underline">Log in</a>
                        <a href="{{ route('register') }}" class="border border-white/80 px-4 py-2 rounded hover:bg-white/10">Get started</a>
                    @endauth
                </div>
            </nav>

            <div class="max-w-3xl mx-auto px-4 pt-16 pb-32 text-center">
                <h1 class="text-4xl sm:text-5xl font-light text-white">How can we help you?</h1>
                <p class="mt-4 text-white/80">Raise a ticket and follow it until it is resolved.</p>
            </div>

            <div class="absolute bottom-0 inset-x-0 h-12 bg-white" style="border-radius: 50% 50% 0 0 / 100% 100% 0 0;"></div>
        </div>

        <main class="pb-20">
            <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid gap-6 sm:grid-cols-3">
                    <x-support-card :href="route('register')" title="Get started">
                        <x-slot name="icon">
                            <path d="M4 19.5A2.5 2.5 0 016.5 17H20" /><path d="M6.5 2H20v20H6.5A2.5 2.5 0 014 19.5v-15A2.5 2.5 0 016.5 2z" />
                        </x-slot>
                        Create an account and you are ready to raise tickets.
                    </x-support-card>

                    <x-support-card :href="route('tickets.create')" title="Raise a ticket">
                        <x-slot name="icon">
                            <circle cx="12" cy="12" r="10" /><path d="M12 8v8M8 12h8" />
                        </x-slot>
                        Tell us what is wrong and choose a priority.
                    </x-support-card>

                    <x-support-card :href="route('tickets.index')" title="Follow progress">
                        <x-slot name="icon">
                            <path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01" />
                        </x-slot>
                        See the status of every ticket you have raised.
                    </x-support-card>
                </div>
            </div>
        </main>
    </body>
</html>