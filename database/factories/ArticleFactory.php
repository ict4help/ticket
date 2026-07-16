<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use App\Services\ArticleService;
use App\Models\Article;
use App\Models\Ticket;

class ArticleFactory extends Factory
{
    protected $model = Article::class;

    public function definition(): array
    {
        $ticket = Ticket::inRandomOrder()->first();

        $body = collect(range(1, rand(3, 8)))->map(fn () => '<p>'.fake()->paragraph().'</p>')->implode("\n");
        
        $bodyPath = ArticleService::saveBody($ticket, $body, true);

        return [
            'ticket_id'      => $ticket?->id ?? 1,
            'ticket_number'  => $ticket?->ticket_number ?? 1001,

            'a_from'         => fake()->safeEmail(),
            'a_to'           => fake()->safeEmail(),
            'a_cc'           => fake()->boolean(30) ? fake()->safeEmail() : null,
            'a_bcc'          => fake()->boolean(10) ? fake()->safeEmail() : null,

            'a_subject'      => fake()->sentence(),
            // 'a_body'         => '<p>' . implode('</p><p>', fake()->paragraphs(rand(2, 5))) . '</p>',
            'a_body'         => $bodyPath,

            'direction'      => fake()->randomElement(['Incoming', 'Outgoing', 'Internal']),
            'is_html'        => true,

            'message_id'     => '<' . fake()->uuid() . '@example.com>',
            'in_reply_to'    => fake()->boolean(40) ? '<' . fake()->uuid() . '@example.com>' : null,
            'references'     => fake()->boolean(40) ? '<' . fake()->uuid() . '@example.com>' : null,

            'mail_date'      => fake()->dateTimeBetween('-30 days', 'now'),

            'status'         => fake()->randomElement(['Draft', 'Send ',]),

            'created_by'     => 2,
            'updated_by'     => 2,
        ];
    }
}