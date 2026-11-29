<?php

namespace Tests\Feature\Comments;

use App\Enums\UserRole;
use App\Models\Comment;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CommentTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_comment(): void
    {
        $ticket = Ticket::factory()->create();

        $this->post(route('tickets.comments.store', $ticket), ['body' => 'Hello'])
            ->assertRedirect('/login');
    }

    public function test_customer_can_reply_to_their_own_ticket(): void
    {
        $customer = User::factory()->create();
        $ticket = Ticket::factory()->create(['user_id' => $customer->id]);

        $this->actingAs($customer)
            ->post(route('tickets.comments.store', $ticket), ['body' => 'Any update on this?'])
            ->assertRedirect(route('tickets.show', $ticket));

        $this->assertDatabaseHas('comments', [
            'ticket_id' => $ticket->id,
            'user_id' => $customer->id,
            'body' => 'Any update on this?',
            'is_internal' => false,
        ]);
    }

    public function test_customer_cannot_reply_to_another_customers_ticket(): void
    {
        $customer = User::factory()->create();
        $ticket = Ticket::factory()->create();

        $this->actingAs($customer)
            ->post(route('tickets.comments.store', $ticket), ['body' => 'Not my ticket'])
            ->assertForbidden();

        $this->assertDatabaseCount('comments', 0);
    }

    public function test_customer_cannot_post_an_internal_note(): void
    {
        $customer = User::factory()->create();
        $ticket = Ticket::factory()->create(['user_id' => $customer->id]);

        $this->actingAs($customer)->post(route('tickets.comments.store', $ticket), [
            'body' => 'Trying to hide this',
            'is_internal' => '1',
        ]);

        $this->assertFalse(Comment::firstOrFail()->is_internal);
    }

    public function test_staff_can_post_an_internal_note(): void
    {
        $agent = User::factory()->create(['role' => UserRole::Agent]);
        $ticket = Ticket::factory()->create();

        $this->actingAs($agent)->post(route('tickets.comments.store', $ticket), [
            'body' => 'Checked the logs, looks like a billing sync issue.',
            'is_internal' => '1',
        ]);

        $this->assertTrue(Comment::firstOrFail()->is_internal);
    }

    public function test_customer_cannot_see_internal_notes(): void
    {
        $customer = User::factory()->create();
        $agent = User::factory()->create(['role' => UserRole::Agent]);
        $ticket = Ticket::factory()->create(['user_id' => $customer->id]);

        Comment::factory()->create([
            'ticket_id' => $ticket->id,
            'user_id' => $agent->id,
            'body' => 'Public answer from the agent',
            'is_internal' => false,
        ]);
        Comment::factory()->create([
            'ticket_id' => $ticket->id,
            'user_id' => $agent->id,
            'body' => 'Private staff note',
            'is_internal' => true,
        ]);

        $this->actingAs($customer)
            ->get(route('tickets.show', $ticket))
            ->assertOk()
            ->assertSee('Public answer from the agent')
            ->assertDontSee('Private staff note');
    }

    public function test_staff_can_see_internal_notes(): void
    {
        $agent = User::factory()->create(['role' => UserRole::Agent]);
        $ticket = Ticket::factory()->create();

        Comment::factory()->create([
            'ticket_id' => $ticket->id,
            'user_id' => $agent->id,
            'body' => 'Private staff note',
            'is_internal' => true,
        ]);

        $this->actingAs($agent)
            ->get(route('tickets.show', $ticket))
            ->assertOk()
            ->assertSee('Private staff note');
    }

    public function test_reply_requires_a_body(): void
    {
        $customer = User::factory()->create();
        $ticket = Ticket::factory()->create(['user_id' => $customer->id]);

        $this->actingAs($customer)
            ->post(route('tickets.comments.store', $ticket), ['body' => ''])
            ->assertSessionHasErrors('body');

        $this->assertDatabaseCount('comments', 0);
    }
}