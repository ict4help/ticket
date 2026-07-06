<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use App\Models\Article;
use App\Models\Ticket;

class ArticleFactory extends Factory
{
    protected $model = Article::class;

    public function definition(): array
    {       

        $ticket = Ticket::inRandomOrder()->first();

        return [
            'ticket_id'      => $ticket?->id ?? 1,
            'ticket_number'  => $ticket?->ticket_number ?? 1001,

            'a_from'         => fake()->safeEmail(),
            'a_to'           => fake()->safeEmail(),
            'a_cc'           => fake()->boolean(30) ? fake()->safeEmail() : null,
            'a_bcc'          => fake()->boolean(10) ? fake()->safeEmail() : null,

            'a_subject'      => fake()->sentence(),
            'a_body'         => '<p>' . implode('</p><p>', fake()->paragraphs(rand(2, 5))) . '</p>',

            'direction'      => fake()->randomElement(['Incoming', 'Outgoing', 'Internal']),
            'is_html'        => true,

            'message_id'     => '<' . fake()->uuid() . '@example.com>',
            'in_reply_to'    => fake()->boolean(40) ? '<' . fake()->uuid() . '@example.com>' : null,
            'references'     => fake()->boolean(40) ? '<' . fake()->uuid() . '@example.com>' : null,

            'mail_date'      => fake()->dateTimeBetween('-30 days', 'now'),

            'mail_status'    => fake()->randomElement([
                'Draft',
                'Queued',
                'Sending',
                'Sent ',
                'Failed',
            ]),

            'sent_at'        => now(),
            'error_message'  => null,

            'created_by'     => 2,
            'updated_by'     => 2,
        ];
    }
}