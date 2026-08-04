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
        static $ticketNumber = 10001;

        $createdAt = fake()->dateTimeBetween('-90 days', 'now');

        $lastReply = fake()->boolean(80)
            ? fake()->dateTimeBetween($createdAt, 'now')
            : null;

        $status = fake()->randomElement(['New', 'Open', 'Unresolved', 'Closed', 'Junk']);

        $createdBy = $status === 'New' ? 2 : fake()->randomElement([3, 4]);
        // no need, will copy the exact value od createdBy - we use this if we have more than 2 numbers
        // $updatedBy = $status === 'New' ? 2 : $createdBy = 3 ? 3 : 4;

        // $customer = User::inRandomOrder()->first();

        switch ($status) {

            case 'New':

                $deletedAt = null;

            break;

            case 'Open':

                $deletedAt = null;

            break;

            case 'Unresolved':

                $deletedAt = null;

            break;

            case 'Closed':

                $deletedAt = null;

            break;

            case 'Junk':

                $deletedAt = now();

            break;
        }

        return [
            // 'ticket_number' => fake()->unique()->numberBetween(10001, 99999),
            // 'ticket_number' => fake()->unique()->randomNumber(8);
            'ticket_number' => $ticketNumber++,

            'status' => $status,

            'priority' => fake()->randomElement(['Critical', 'High', 'Medium', 'Low']),

            'title' => fake()->sentence(6),

            'customer' => fake()->unique()->safeEmail(),
            // 'customer' => $customer->email,

            // 'owner' => User::inRandomOrder()->value('id') ?? 1,
            // 'owner' => fake()->randomElement([3, 4]), // We choose only 2 users IDs
            'owner' => $status === 'New'
                ? 2
                : fake()->randomElement([3, 4]),

            'created_by' => $createdBy,
            'updated_by' => $createdBy,

            'created_at' => $createdAt,
            'updated_at' => $lastReply ?? $createdAt,

            'deleted_at' => $deletedAt,
        ];
    }
}