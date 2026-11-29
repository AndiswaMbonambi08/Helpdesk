<?php

namespace Tests\Feature\Tickets;

use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
use App\Enums\UserRole;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TicketManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_staff_can_change_status_priority_and_assignee(): void
    {
        $admin = User::factory()->create(['role' => UserRole::Admin]);
        $agent = User::factory()->create(['role' => UserRole::Agent]);
        $ticket = Ticket::factory()->create([
            'status' => TicketStatus::Open,
            'priority' => TicketPriority::Low,
            'assigned_to' => null,
        ]);

        $this->actingAs($admin)
            ->patch(route('tickets.manage', $ticket), [
                'status' => 'in_progress',
                'priority' => 'urgent',
                'assigned_to' => $agent->id,
            ])
            ->assertRedirect(route('tickets.show', $ticket));

        $ticket->refresh();

        $this->assertSame(TicketStatus::InProgress, $ticket->status);
        $this->assertSame(TicketPriority::Urgent, $ticket->priority);
        $this->assertSame($agent->id, $ticket->assigned_to);
    }

    public function test_customer_cannot_manage_even_their_own_ticket(): void
    {
        $customer = User::factory()->create();
        $ticket = Ticket::factory()->create([
            'user_id' => $customer->id,
            'status' => TicketStatus::Open,
        ]);

        $this->actingAs($customer)
            ->patch(route('tickets.manage', $ticket), [
                'status' => 'closed',
                'priority' => 'low',
            ])
            ->assertForbidden();

        $this->assertSame(TicketStatus::Open, $ticket->fresh()->status);
    }

    public function test_ticket_cannot_be_assigned_to_a_customer(): void
    {
        $agent = User::factory()->create(['role' => UserRole::Agent]);
        $customer = User::factory()->create();
        $ticket = Ticket::factory()->create();

        $this->actingAs($agent)
            ->patch(route('tickets.manage', $ticket), [
                'status' => 'open',
                'priority' => 'low',
                'assigned_to' => $customer->id,
            ])
            ->assertSessionHasErrors('assigned_to');

        $this->assertNull($ticket->fresh()->assigned_to);
    }

    public function test_staff_can_unassign_a_ticket(): void
    {
        $agent = User::factory()->create(['role' => UserRole::Agent]);
        $ticket = Ticket::factory()->create(['assigned_to' => $agent->id]);

        $this->actingAs($agent)
            ->patch(route('tickets.manage', $ticket), [
                'status' => 'open',
                'priority' => 'low',
                'assigned_to' => '',
            ])
            ->assertRedirect(route('tickets.show', $ticket));

        $this->assertNull($ticket->fresh()->assigned_to);
    }

    public function test_invalid_status_is_rejected(): void
    {
        $agent = User::factory()->create(['role' => UserRole::Agent]);
        $ticket = Ticket::factory()->create(['status' => TicketStatus::Open]);

        $this->actingAs($agent)
            ->patch(route('tickets.manage', $ticket), [
                'status' => 'banana',
                'priority' => 'low',
            ])
            ->assertSessionHasErrors('status');

        $this->assertSame(TicketStatus::Open, $ticket->fresh()->status);
    }

    public function test_manage_panel_is_shown_only_to_staff(): void
    {
        $customer = User::factory()->create();
        $agent = User::factory()->create(['role' => UserRole::Agent]);
        $ticket = Ticket::factory()->create(['user_id' => $customer->id]);

        $this->actingAs($customer)
            ->get(route('tickets.show', $ticket))
            ->assertOk()
            ->assertDontSee('Manage ticket');

        $this->actingAs($agent)
            ->get(route('tickets.show', $ticket))
            ->assertOk()
            ->assertSee('Manage ticket');
    }
}