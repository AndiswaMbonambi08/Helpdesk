<x-app-layout>
    <x-slot name="header">
        <div class="text-center">
            <h1 class="text-4xl sm:text-5xl font-light text-white">How can we help you?</h1>
            <p class="mt-4 text-white/80">Welcome back, {{ auth()->user()->name }}.</p>
        </div>
    </x-slot>

    <div class="pb-16">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid gap-6 sm:grid-cols-3">
                <x-support-card :href="route('tickets.create')" title="Raise a ticket">
                    <x-slot name="icon">
                        <circle cx="12" cy="12" r="10" /><path d="M12 8v8M8 12h8" />
                    </x-slot>
                    Describe your problem and we will get it to the right person.
                </x-support-card>

                <x-support-card :href="route('tickets.index')" :title="auth()->user()->isStaff() ? 'All tickets' : 'Your tickets'">
                    <x-slot name="icon">
                        <path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01" />
                    </x-slot>
                    @if (auth()->user()->isStaff())
                        See every ticket from every customer.
                    @else
                        Follow the status of everything you have raised.
                    @endif
                </x-support-card>

                <x-support-card :href="route('profile.edit')" title="Account and settings">
                    <x-slot name="icon">
                        <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2" /><circle cx="12" cy="7" r="4" />
                    </x-slot>
                    Update your name, email and password.
                </x-support-card>
            </div>
        </div>
    </div>
</x-app-layout>