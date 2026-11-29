<?php

namespace App\Http\Controllers;

use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
use App\Http\Requests\StoreTicketRequest;
use App\Models\Category;
use App\Models\Ticket;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class TicketController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Ticket::class);

        $tickets = Ticket::query()
            ->visibleTo($request->user())
            ->with(['category', 'customer', 'assignee'])
            ->latest()
            ->paginate(10);

        return view('tickets.index', compact('tickets'));
    }

    public function create(): View
    {
        Gate::authorize('create', Ticket::class);

        return view('tickets.create', [
            'categories' => Category::orderBy('name')->get(),
            'priorities' => TicketPriority::cases(),
        ]);
    }

    public function store(StoreTicketRequest $request): RedirectResponse
    {
        // Only validated fields are used, so status and assignee can never come from the customer.
        $ticket = $request->user()->tickets()->create([
            ...$request->validated(),
            'status' => TicketStatus::Open,
        ]);

        return redirect()
            ->route('tickets.show', $ticket)
            ->with('status', 'Ticket created.');
    }

    public function show(Request $request, Ticket $ticket): View
    {
        Gate::authorize('view', $ticket);

        $user = $request->user();

        $ticket->load(['category', 'customer', 'assignee']);

        $comments = $ticket->comments()
            ->visibleTo($user)
            ->with('author')
            ->oldest()
            ->get();

        $agents = $user->isStaff()
            ? \App\Models\User::whereIn('role', ['agent', 'admin'])->orderBy('name')->get()
            : collect();

        return view('tickets.show', compact('ticket', 'comments', 'agents'));
    }
}