<?php

namespace App\Services;

use App\Models\Ticket;

class TicketService
{
    public static  function generateTicketNumber(): int
    {
        $last = Ticket::orderByDesc('ticket_number')->first();

        return $last
            ? ((int) $last->ticket_number + 1)
            : 100000;
    }
}