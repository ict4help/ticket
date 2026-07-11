<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MailQueue;
use App\Models\Ticket;
use App\Models\Article;
use App\Models\Customer;
use App\Models\Setting;
use App\Models\User;
use Auth;

class DashboardsController extends Controller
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
            $ticketStats = [
                'New' => Ticket::where('status', 'New')->count(),
                'Open' => Ticket::where('status', 'Open')->count(),
                'Pending' => Ticket::where('status', 'Pending')->count(),
                'Resolved' => Ticket::where('status', 'Resolved')->count(),
                'Closed' => Ticket::where('status', 'Closed')->count(),
            ];

            $ticketPriority = [
                'Critical' => Ticket::where('priority', 'Critical')->count(),
                'High'     => Ticket::where('priority', 'High')->count(),
                'Medium'   => Ticket::where('priority', 'Medium')->count(),
                'Low'      => Ticket::where('priority', 'Low')->count(),
            ];

            $hours = collect(range(0, 23))->mapWithKeys(function ($hour) {
                return [sprintf('%02d:00', $hour) => 0];
            });

            $hourStats = Ticket::where('created_at', '>=', now()->subDays(30))
            ->selectRaw('HOUR(created_at) as hour, COUNT(*) as total')
            ->groupBy('hour')
            ->pluck('total', 'hour');

            foreach ($hourStats as $hour => $total) {
                $hours[sprintf('%02d:00', $hour)] = $total;
            }

            $ticketHours = collect(range(0, 23))->mapWithKeys(function ($hour) use ($hourStats) {
                return [
                    sprintf('%02d:00', $hour) => $hourStats[$hour] ?? 0
                ];
            });

            $recentActivities = Ticket::with(['assignedOwner'])->latest('updated_at')->take(10)->get();

            $mineTickets = null;
            $tickets = Ticket::get();
            $newTickets = $tickets->where('status', 'New');
            $openTickets = $tickets->where('status', 'Open');
            $myOpenTickets = $tickets->where('owner', auth()->id())->where('status', 'Open');
            $myDraftAricles = Article::where('created_by', Auth::id())->where('status', 'Draft')->get();
            $ticketsCount = $tickets->count();
            $ticketsOpenCount = $tickets->where('status', 'Open')->count();
            $ticketsNewCount = $tickets->where('status', 'New')->count();

            $users = User::get();
            $userActive = $users->where('status', 'New');
            $usersCount = $users->count();
            $usersActiveCount = $users->where('status', 'Active')->count();
            $usersInactiveCount = $users->where('status', 'Inactive')->count();

            return view('dashboard', compact('ticketStats', 'ticketPriority', 'ticketHours', 'recentActivities', 'mineTickets', 'newTickets', 'openTickets', 'myOpenTickets', 'myDraftAricles', 'users', 'usersCount', 'usersActiveCount', 'usersInactiveCount', 'ticketsCount', 'ticketsNewCount', 'ticketsOpenCount'));
        }
        elseif (Auth::user()->role == 'User') {
            $users = User::get();
            $mineTickets = Ticket::mine()->get();

            return view('dashboard', compact('users', 'mineTickets'));
        }        
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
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
