<?php

namespace Tests\Feature\Policies;

use App\Enums\UserRole;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TicketPolicyTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_view_only_their_own_ticket(): void
    {
        $customer = User::factory()->create();
        $own = Ticket::factory()->create(['user_id' => $customer->id]);
        $other = Ticket::factory()->create();

        $this->assertTrue($customer->can('view', $own));
        $this->assertFalse($customer->can('view', $other));
    }

    public function test_customer_can_reply_only_to_their_own_ticket(): void
    {
        $customer = User::factory()->create();
        $own = Ticket::factory()->create(['user_id' => $customer->id]);
        $other = Ticket::factory()->create();

        $this->assertTrue($customer->can('reply', $own));
        $this->assertFalse($customer->can('reply', $other));
    }

    public function test_staff_can_view_and_reply_to_any_ticket(): void
    {
        $ticket = Ticket::factory()->create();

        foreach ([UserRole::Agent, UserRole::Admin] as $role) {
            $staff = User::factory()->create(['role' => $role]);

            $this->assertTrue($staff->can('view', $ticket));
            $this->assertTrue($staff->can('reply', $ticket));
        }
    }

    public function test_only_staff_can_manage_tickets_and_post_internal_notes(): void
    {
        $customer = User::factory()->create();
        $agent = User::factory()->create(['role' => UserRole::Agent]);
        $ticket = Ticket::factory()->create(['user_id' => $customer->id]);

        $this->assertFalse($customer->can('manage', $ticket));
        $this->assertFalse($customer->can('postInternalNote', $ticket));
        $this->assertTrue($agent->can('manage', $ticket));
        $this->assertTrue($agent->can('postInternalNote', $ticket));
    }
}