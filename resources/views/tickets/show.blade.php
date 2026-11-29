<x-app-layout>
    <x-slot name="header">
        <h2 class="font-light text-3xl text-white">
            {{ __('Ticket') }} #{{ $ticket->id }}
        </h2>
    </x-slot>

    <div class="pb-16">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <x-auth-session-status :status="session('status')" />

            <div class="p-6 bg-white shadow-md ring-1 ring-black/5 sm:rounded-lg text-gray-800">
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

            @can('manage', $ticket)
                @include('tickets.partials.manage')
            @endcan

            <div class="space-y-4">
                <h3 class="text-xl font-semibold text-brand-500">Conversation</h3>

                @forelse ($comments as $comment)
                    <div @class([
                        'p-5 shadow-md ring-1 ring-black/5 sm:rounded-lg text-gray-800',
                        'bg-white' => ! $comment->is_internal,
                        'bg-amber-50 ring-amber-200' => $comment->is_internal,
                    ])>
                        <div class="flex items-center justify-between text-sm">
                            <div class="font-semibold">
                                {{ $comment->author->name }}
                                @if ($comment->author->isStaff())
                                    <span class="ms-1 text-xs font-medium text-brand-600">Staff</span>
                                @endif
                                @if ($comment->is_internal)
                                    <span class="ms-1 text-xs font-medium text-amber-700">Internal note</span>
                                @endif
                            </div>
                            <div class="text-gray-500">{{ $comment->created_at->format('d M Y H:i') }}</div>
                        </div>
                        <p class="mt-2 whitespace-pre-line">{{ $comment->body }}</p>
                    </div>
                @empty
                    <p class="text-sm text-gray-500">No replies yet.</p>
                @endforelse
            </div>

            <div class="p-6 bg-white shadow-md ring-1 ring-black/5 sm:rounded-lg">
                <form method="POST" action="{{ route('tickets.comments.store', $ticket) }}" class="space-y-4">
                    @csrf

                    <div>
                        <x-input-label for="body" :value="__('Your reply')" />
                        <textarea id="body" name="body" rows="4" class="mt-1 block w-full border-gray-300 focus:border-brand-500 focus:ring-brand-500 rounded-md shadow-sm" required>{{ old('body') }}</textarea>
                        <x-input-error :messages="$errors->get('body')" class="mt-2" />
                    </div>

                    @if (auth()->user()->isStaff())
                        <label class="inline-flex items-center gap-2 text-sm text-gray-700">
                            <input type="checkbox" name="is_internal" value="1" @checked(old('is_internal')) class="rounded border-gray-300 text-brand-600 focus:ring-brand-500">
                            Internal note (customers cannot see this)
                        </label>
                    @endif

                    <div>
                        <x-primary-button>{{ __('Post reply') }}</x-primary-button>
                    </div>
                </form>
            </div>

            <a href="{{ route('tickets.index') }}" class="inline-block text-sm text-gray-600 hover:underline">&larr; Back to tickets</a>
        </div>
    </div>
</x-app-layout>