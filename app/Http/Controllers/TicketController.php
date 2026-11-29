<?php

namespace App\Http\Controllers;

use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
use App\Http\Requests\StoreTicketRequest;
use App\Models\Category;
use App\Models\Ticket;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TicketController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $tickets = Ticket::query()
            ->with(['category', 'customer', 'assignee'])
            ->when(! $user->isStaff(), fn ($query) => $query->where('user_id', $user->id))
            ->latest()
            ->paginate(10);

        return view('tickets.index', compact('tickets'));
    }

    public function create(): View
    {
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
        $user = $request->user();

        // Temporary rule. This moves into a policy on feature/policies.
        abort_unless($user->isStaff() || $ticket->user_id === $user->id, 403);

        $ticket->load(['category', 'customer', 'assignee']);

        $comments = $ticket->comments()
            ->visibleTo($user)
            ->with('author')
            ->oldest()
            ->get();

        return view('tickets.show', compact('ticket', 'comments'));
    }
}