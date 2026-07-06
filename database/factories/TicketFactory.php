<?php

namespace Database\Factories;

use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class TicketFactory extends Factory
{
    protected $model = Ticket::class;

    public function definition(): array
    {
        $createdAt = fake()->dateTimeBetween('-90 days', 'now');

        $lastReply = fake()->boolean(80)
            ? fake()->dateTimeBetween($createdAt, 'now')
            : null;

        return [
            'ticket_number' => fake()->unique()->numberBetween(100000, 999999),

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

            'customer' => fake()->safeEmail(),

            // 'owner' => User::inRandomOrder()->value('id') ?? 1,
            'owner' => fake()->randomElement([3, 4]), // We choose only 2 users IDs

            'article_count' => fake()->numberBetween(1, 10),

            'attachment_count' => fake()->numberBetween(0, 15),

            'last_article_id' => null,

            'last_reply_at' => $lastReply,

            'last_customer_reply_at' => fake()->boolean(70)
                ? fake()->dateTimeBetween($createdAt, 'now')
                : null,

            'last_agent_reply_at' => fake()->boolean(70)
                ? fake()->dateTimeBetween($createdAt, 'now')
                : null,

            'created_by' => 2,
            'updated_by' => 2,

            'created_at' => $createdAt,
            'updated_at' => $lastReply ?? $createdAt,
        ];
    }
}