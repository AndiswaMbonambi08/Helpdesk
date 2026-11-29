<div class="p-6 bg-white shadow-md ring-1 ring-black/5 sm:rounded-lg">
    <h3 class="text-xl font-semibold text-brand-500">Manage ticket</h3>

    <form method="POST" action="{{ route('tickets.manage', $ticket) }}" class="mt-4 grid gap-4 sm:grid-cols-3">
        @csrf
        @method('PATCH')

        <div>
            <x-input-label for="status" :value="__('Status')" />
            <select id="status" name="status" class="mt-1 block w-full border-gray-300 focus:border-brand-500 focus:ring-brand-500 rounded-md shadow-sm">
                @foreach (\App\Enums\TicketStatus::cases() as $status)
                    <option value="{{ $status->value }}" @selected(old('status', $ticket->status->value) === $status->value)>{{ $status->label() }}</option>
                @endforeach
            </select>
            <x-input-error :messages="$errors->get('status')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="priority" :value="__('Priority')" />
            <select id="priority" name="priority" class="mt-1 block w-full border-gray-300 focus:border-brand-500 focus:ring-brand-500 rounded-md shadow-sm">
                @foreach (\App\Enums\TicketPriority::cases() as $priority)
                    <option value="{{ $priority->value }}" @selected(old('priority', $ticket->priority->value) === $priority->value)>{{ $priority->label() }}</option>
                @endforeach
            </select>
            <x-input-error :messages="$errors->get('priority')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="assigned_to" :value="__('Assigned to')" />
            <select id="assigned_to" name="assigned_to" class="mt-1 block w-full border-gray-300 focus:border-brand-500 focus:ring-brand-500 rounded-md shadow-sm">
                <option value="">Unassigned</option>
                @foreach ($agents as $agent)
                    <option value="{{ $agent->id }}" @selected((int) old('assigned_to', $ticket->assigned_to) === $agent->id)>{{ $agent->name }}</option>
                @endforeach
            </select>
            <x-input-error :messages="$errors->get('assigned_to')" class="mt-2" />
        </div>

        <div class="sm:col-span-3">
            <x-primary-button>{{ __('Save changes') }}</x-primary-button>
        </div>
    </form>
</div>