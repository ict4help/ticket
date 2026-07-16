<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Ticket;
use App\Models\Customer;
use App\Models\User;

class TicketFactory extends Factory
{
    protected $model = Ticket::class;

    public function definition(): array
    {
        $customer = Customer::inRandomOrder()->first();

        $createdAt = fake()->dateTimeBetween('-90 days', 'now');

        $lastReply = fake()->boolean(80)
            ? fake()->dateTimeBetween($createdAt, 'now')
            : null;

        return [
            'ticket_number' => fake()->unique()->numberBetween(1001, 1101),

            'status' => fake()->randomElement([
                'New',
                'Open',
                'Pending',
                'Resolved',
                'Closed',
            ]),

            'priority' => fake()->randomElement([
                'Critical',
                'High',
                'Medium',
                'Low',
            ]),

            'title' => fake()->sentence(6),

            // 'customer' => fake()->safeEmail(),
            'customer' => $customer?->email,

            // 'owner' => User::inRandomOrder()->value('id') ?? 1,
            'owner' => fake()->randomElement([3, 4]), // We choose only 2 users IDs

            'created_by' => 2,
            'updated_by' => 2,

            'created_at' => $createdAt,
            'updated_at' => $lastReply ?? $createdAt,
        ];
    }
}