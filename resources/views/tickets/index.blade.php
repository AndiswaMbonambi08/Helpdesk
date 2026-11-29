<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-light text-3xl text-white">
                {{ __('Tickets') }}
            </h2>
            <a href="{{ route('tickets.create') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                {{ __('New ticket') }}
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <div class="bg-white overflow-x-auto shadow-md ring-1 ring-black/5 sm:rounded-lg">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50 text-left text-gray-600">
                        <tr>
                            <th class="px-4 py-3">#</th>
                            <th class="px-4 py-3">Subject</th>
                            @if (auth()->user()->isStaff())
                                <th class="px-4 py-3">Customer</th>
                                <th class="px-4 py-3">Assigned to</th>
                            @endif
                            <th class="px-4 py-3">Category</th>
                            <th class="px-4 py-3">Priority</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Created</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-gray-800">
                        @forelse ($tickets as $ticket)
                            <tr>
                                <td class="px-4 py-3">{{ $ticket->id }}</td>
                                <td class="px-4 py-3">
                                    <a href="{{ route('tickets.show', $ticket) }}" class="text-brand-600 hover:underline">{{ $ticket->subject }}</a>
                                </td>
                                @if (auth()->user()->isStaff())
                                    <td class="px-4 py-3">{{ $ticket->customer->name }}</td>
                                    <td class="px-4 py-3">{{ $ticket->assignee?->name ?? 'Unassigned' }}</td>
                                @endif
                                <td class="px-4 py-3">{{ $ticket->category?->name ?? 'None' }}</td>
                                <td class="px-4 py-3">{{ $ticket->priority->label() }}</td>
                                <td class="px-4 py-3">{{ $ticket->status->label() }}</td>
                                <td class="px-4 py-3">{{ $ticket->created_at->format('d M Y') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-4 py-6 text-center text-gray-500">No tickets yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $tickets->links() }}
            </div>
        </div>
    </div>
</x-app-layout>