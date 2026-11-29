<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCommentRequest;
use App\Models\Ticket;
use Illuminate\Http\RedirectResponse;

class CommentController extends Controller
{
    public function store(StoreCommentRequest $request, Ticket $ticket): RedirectResponse
    {
        $user = $request->user();

        $ticket->comments()->create([
            'user_id' => $user->id,
            'body' => $request->validated('body'),
            // Only users allowed to post internal notes can set the flag. For everyone else it is ignored.
            'is_internal' => $user->can('postInternalNote', $ticket) && $request->boolean('is_internal'),
        ]);

        return redirect()
            ->route('tickets.show', $ticket)
            ->with('status', 'Reply added.');
    }
}