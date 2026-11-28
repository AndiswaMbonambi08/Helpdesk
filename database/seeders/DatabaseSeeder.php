<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Tag;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Seeded users share the factory's development-only default password.
        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'role' => UserRole::Admin,
        ]);

        $agents = User::factory()
            ->count(2)
            ->sequence(
                ['name' => 'Agent One', 'email' => 'agent1@example.com'],
                ['name' => 'Agent Two', 'email' => 'agent2@example.com'],
            )
            ->create(['role' => UserRole::Agent]);

        $demoCustomer = User::factory()->create([
            'name' => 'Demo Customer',
            'email' => 'customer@example.com',
        ]);

        $customers = collect([$demoCustomer])->merge(User::factory()->count(4)->create());
        $participants = $customers->merge($agents);

        $categories = collect(['Billing', 'Technical Support', 'Account Access', 'Feature Request'])
            ->map(fn (string $name) => Category::create(['name' => $name]));

        $tags = collect(['bug', 'question', 'refund', 'urgent-fix'])
            ->map(fn (string $name) => Tag::create(['name' => $name]));

        for ($i = 0; $i < 25; $i++) {
            $ticket = Ticket::factory()->create([
                'user_id' => $customers->random()->id,
                'category_id' => $categories->random()->id,
                'assigned_to' => fake()->boolean(60) ? $agents->random()->id : null,
            ]);

            $ticket->tags()->attach(
                $tags->random(fake()->numberBetween(1, 3))->pluck('id')->all()
            );

            $commentCount = fake()->numberBetween(0, 4);

            for ($c = 0; $c < $commentCount; $c++) {
                $author = $participants->random();

                Comment::factory()->create([
                    'ticket_id' => $ticket->id,
                    'user_id' => $author->id,
                    'is_internal' => $author->isStaff() && fake()->boolean(30),
                ]);
            }
        }
    }
}