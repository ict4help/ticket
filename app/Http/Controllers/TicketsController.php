<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Services\TicketService;
use App\Models\MailQueue;
use App\Models\Ticket;
use App\Models\Article;
use App\Models\User;

class TicketsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $statUsers = User::selectRaw("
            COUNT(*) as total,
            SUM(CASE WHEN status = 'Active' THEN 1 ELSE 0 END) as active,
            SUM(CASE WHEN status = 'Inactive' THEN 1 ELSE 0 END) as inactive
        ")->first();

        $statTickets = Ticket::selectRaw("
            COUNT(*) as total,
            SUM(CASE WHEN status = 'New' THEN 1 ELSE 0 END) as new,
            SUM(CASE WHEN status = 'Open' THEN 1 ELSE 0 END) as open
        ")->first();        
        
        if (Auth::user()->role == 'Admin' OR Auth::user()->role == 'Agent') {
            $mailQueues = MailQueue::all();
            $myTickets = Ticket::mine()->get();
            $tickets = Ticket::get();
            $newTickets = $tickets->where('status', 'New');
            $openTickets = $tickets->where('status', 'Open');
            $myOpenTickets = $tickets->where('owner', auth()->id())->where('status', 'Open');
            $ticketsCount = $tickets->count();
            $ticketsOpenCount = $tickets->where('status', 'Open')->count();
            $ticketsNewCount = $tickets->where('status', 'New')->count();

            $users = User::get();
            $userActive = $users->where('status', 'New');
            $usersCount = $users->count();
            $usersActiveCount = $users->where('status', 'Active')->count();
            $usersInactiveCount = $users->where('status', 'Inactive')->count();

            return view('ticket.index', compact('mailQueues', 'myTickets', 'tickets', 'newTickets', 'openTickets', 'myOpenTickets', 'usersCount', 'usersActiveCount', 'usersInactiveCount', 'ticketsCount', 'ticketsNewCount', 'ticketsOpenCount'));

        }
        elseif (Auth::user()->role == 'User') {
            $users = User::get();
            $myTickets = Ticket::mine()->get();

            return view('ticket.index', compact('users', 'myTickets'));
        }

        
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $customers = User::get();

        return view('ticket.create', compact('customers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request->validate([
            'title'      => 'required|string|max:255',
            'priority'   => 'required|string',
            'customer'   => 'nullable|integer',
            'owner'      => 'nullable|integer',

            'a_from'     => 'nullable|email',
            'a_to'       => 'nullable|string',
            'a_cc'       => 'nullable|string',
            'a_bcc'      => 'nullable|string',
            'a_subject'  => 'nullable|string|max:255',
            'a_body'     => 'required|string',
            'is_html'    => 'nullable|boolean',
        ]);

        // Use &$ticket only if you need the created model after the transaction
        DB::transaction(function () use ($request, &$ticket) {

            $ticket = Ticket::create([
                'ticket_number'            => TicketService::generateTicketNumber(),
                'status'                   => $request->action === 'Send' ? 'Open' : 'Draft',
                'priority'                 => $request->priority,
                'title'                    => $request->title,
                'customer'                 => $request->customer,
                'owner'                    => $request->owner,
                'article_count'            => 0,
                'attachment_count'         => 0,
                'created_by'               => Auth::id(),
                'updated_by'               => Auth::id(),
            ]);

            $article = Article::create([
                'ticket_id'        => $ticket->id,
                'ticket_number'    => $ticket->ticket_number,

                'a_from'           => $request->a_from,
                'a_to'             => $request->a_to,
                'a_cc'             => $request->a_cc,
                'a_bcc'            => $request->a_bcc,
                'a_subject'        => $request->a_subject,
                'a_body'           => $request->a_body,

                'direction'        => 'outgoing',
                'is_html'          => $request->boolean('is_html'),

                'message_id'       => Str::uuid().'@'.parse_url(config('app.url'), PHP_URL_HOST),

                'mail_status'      => $request->action === 'Send'
                                        ? 'Queued'
                                        : 'Draft',

                'mail_date'        => now(),

                'created_by'       => Auth::id(),
                'updated_by'       => Auth::id(),
            ]);

            $ticket->update([
                'article_count'        => 1,
                'last_article_id'      => $article->id,
                'last_reply_at'        => now(),
                'last_agent_reply_at'  => now(),
            ]);

            if ($request->action === 'Send') {

                MailQueue::create([
                    'article_id'   => $article->id,
                    'status'       => 'Pending',
                    'attempts'     => 0,
                    'available_at' => now(),
                    'sent_at' => now(),
                    'error' => '',
                ]);
            }

            // Attachment upload can be handled here
        });

        return redirect()
            ->route('ticket.show', $ticket)
            ->with('success', 'Ticket created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
