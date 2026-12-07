<?php

namespace Tests\Feature;

use App\Models\Comment;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DatabaseSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeded_comments_respect_ticket_ownership_and_internal_note_permissions(): void
    {
        fake()->seed(134);

        $this->seed();

        $this->assertSame(25, Ticket::count());

        $comments = Comment::all();

        $this->assertNotEmpty($comments);

        foreach ($comments as $comment) {
            $author = User::findOrFail($comment->user_id);
            $ticket = Ticket::findOrFail($comment->ticket_id);

            $this->assertTrue(
                $author->isStaff() || $author->id === $ticket->user_id,
                "Comment {$comment->id} must belong to staff or the ticket owner."
            );

            if ($comment->is_internal) {
                $this->assertTrue(
                    $author->isStaff(),
                    "Internal comment {$comment->id} must have a staff author."
                );
            }
        }
    }
}
