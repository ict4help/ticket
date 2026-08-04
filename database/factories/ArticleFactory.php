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

        $direction = fake()->randomElement(['Incoming', 'Outgoing', 'Internal']);

        $createdBy = fake()->randomElement([3, 4]);
        // no need, will copy the exact value od createdBy - we use this if we have more than 2 numbers
        // $updatedBy = $createdBy = 3 ? 3 : 4;

        switch ($direction) {

            case 'Incoming':

                // Client -> TMS
                $from = $ticket->customer;
                $to   = 'tms@example.com';
                $cc   = null;
                $bcc  = null;
                $status  = 'Received';

            break;

            case 'Outgoing':

                // TMS -> Client
                $from = 'tms@example.com';
                $to   = $ticket->customer;
                $cc   = null;
                $bcc  = null;
                $status  = fake()->randomElement(['Draft', 'Send']);

            break;

            case 'Internal':

                // TMS -> Agent/User
                $staffEmail = $ticket->owner == 3
                    ? 'agent@admin.com'
                    : 'user@admin.com';

                $from = 'tms@example.com';
                $to   = $staffEmail;
                $cc   = null;
                $bcc  = null;
                $status  = fake()->randomElement(['Draft', 'Send ']);

            break;
        }

        return [
            'ticket_id'      => $ticket?->id,
            'ticket_number'  => $ticket?->ticket_number,

            'a_from'         => $ticket->customer,
            'a_to'           => $to,
            'a_cc'           => $cc,
            'a_bcc'          => $bcc,

            'a_subject'      => fake()->sentence(),
            // 'a_body'         => '<p>' . implode('</p><p>', fake()->paragraphs(rand(2, 5))) . '</p>',
            'a_body'         => $bodyPath,

            'direction'      => $direction,
            
            'message_id'     => '<' . fake()->uuid() . '@example.com>',
            'in_reply_to'    => fake()->boolean(40) ? '<' . fake()->uuid() . '@example.com>' : null,
            'references'     => fake()->boolean(40) ? '<' . fake()->uuid() . '@example.com>' : null,

            'mail_date'      => fake()->dateTimeBetween('-30 days', 'now'),

            'status'         => $status,

            'created_by'     => $createdBy,
            'updated_by'     => $createdBy,
        ];
    }
}