<?php

namespace Tests\Feature\Tickets;

use App\Enums\TicketStatus;
use App\Enums\UserRole;
use App\Models\Category;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TicketTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get('/tickets')->assertRedirect('/login');
    }

    public function test_customer_can_create_a_ticket(): void
    {
        $customer = User::factory()->create();
        $category = Category::factory()->create();

        $response = $this->actingAs($customer)->post('/tickets', [
            'subject' => 'Cannot log in',
            'description' => 'The login page shows an error.',
            'category_id' => $category->id,
            'priority' => 'high',
        ]);

        $ticket = Ticket::firstOrFail();

        $response->assertRedirect(route('tickets.show', $ticket));
        $this->assertSame($customer->id, $ticket->user_id);
        $this->assertSame(TicketStatus::Open, $ticket->status);
    }

    public function test_customer_cannot_set_status_or_assignee(): void
    {
        $customer = User::factory()->create();
        $agent = User::factory()->create(['role' => UserRole::Agent]);
        $category = Category::factory()->create();

        $this->actingAs($customer)->post('/tickets', [
            'subject' => 'Sneaky ticket',
            'description' => 'Trying to set staff fields.',
            'category_id' => $category->id,
            'priority' => 'low',
            'status' => 'closed',
            'assigned_to' => $agent->id,
        ]);

        $ticket = Ticket::firstOrFail();

        $this->assertSame(TicketStatus::Open, $ticket->status);
        $this->assertNull($ticket->assigned_to);
    }

    public function test_ticket_requires_valid_fields(): void
    {
        $customer = User::factory()->create();

        $this->actingAs($customer)
            ->post('/tickets', [])
            ->assertSessionHasErrors(['subject', 'description', 'category_id', 'priority']);

        $this->actingAs($customer)
            ->post('/tickets', [
                'subject' => 'Bad priority',
                'description' => 'Details',
                'category_id' => 9999,
                'priority' => 'extreme',
            ])
            ->assertSessionHasErrors(['category_id', 'priority']);

        $this->assertDatabaseCount('tickets', 0);
    }

    public function test_customer_only_sees_their_own_tickets(): void
    {
        $customer = User::factory()->create();
        $other = User::factory()->create();

        Ticket::factory()->create(['user_id' => $customer->id, 'subject' => 'My own ticket']);
        Ticket::factory()->create(['user_id' => $other->id, 'subject' => 'Someone elses ticket']);

        $this->actingAs($customer)
            ->get('/tickets')
            ->assertOk()
            ->assertSee('My own ticket')
            ->assertDontSee('Someone elses ticket');
    }

    public function test_staff_see_all_tickets(): void
    {
        $agent = User::factory()->create(['role' => UserRole::Agent]);

        Ticket::factory()->create(['subject' => 'First customer ticket']);
        Ticket::factory()->create(['subject' => 'Second customer ticket']);

        $this->actingAs($agent)
            ->get('/tickets')
            ->assertOk()
            ->assertSee('First customer ticket')
            ->assertSee('Second customer ticket');
    }

    public function test_customer_can_view_their_own_ticket(): void
    {
        $customer = User::factory()->create();
        $ticket = Ticket::factory()->create(['user_id' => $customer->id, 'subject' => 'Visible ticket']);

        $this->actingAs($customer)
            ->get(route('tickets.show', $ticket))
            ->assertOk()
            ->assertSee('Visible ticket');
    }

    public function test_customer_cannot_view_another_customers_ticket(): void
    {
        $customer = User::factory()->create();
        $ticket = Ticket::factory()->create();

        $this->actingAs($customer)
            ->get(route('tickets.show', $ticket))
            ->assertForbidden();
    }

    public function test_staff_can_view_any_ticket(): void
    {
        $admin = User::factory()->create(['role' => UserRole::Admin]);
        $ticket = Ticket::factory()->create();

        $this->actingAs($admin)
            ->get(route('tickets.show', $ticket))
            ->assertOk();
    }
}