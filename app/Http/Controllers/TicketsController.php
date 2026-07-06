<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MailQueue;
use App\Models\Ticket;
use App\Models\User;
use Auth;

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
        return view('ticket.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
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
