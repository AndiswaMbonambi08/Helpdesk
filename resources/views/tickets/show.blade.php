<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Ticket') }} #{{ $ticket->id }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-4">
            <x-auth-session-status :status="session('status')" />

            <div class="p-6 bg-white shadow-sm sm:rounded-lg text-gray-800">
                <h3 class="text-lg font-semibold">{{ $ticket->subject }}</h3>

                <dl class="mt-4 grid grid-cols-2 gap-4 text-sm">
                    <div>
                        <dt class="text-gray-500">Status</dt>
                        <dd>{{ $ticket->status->label() }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Priority</dt>
                        <dd>{{ $ticket->priority->label() }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Category</dt>
                        <dd>{{ $ticket->category?->name ?? 'None' }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Raised by</dt>
                        <dd>{{ $ticket->customer->name }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Assigned to</dt>
                        <dd>{{ $ticket->assignee?->name ?? 'Unassigned' }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Created</dt>
                        <dd>{{ $ticket->created_at->format('d M Y H:i') }}</dd>
                    </div>
                </dl>

                <div class="mt-6">
                    <h4 class="text-sm text-gray-500">Description</h4>
                    <p class="mt-1 whitespace-pre-line">{{ $ticket->description }}</p>
                </div>
            </div>

            <a href="{{ route('tickets.index') }}" class="text-sm text-gray-600 hover:underline">&larr; Back to tickets</a>
        </div>
    </div>
</x-app-layout>