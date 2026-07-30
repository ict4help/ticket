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
        if (auth()->user()->isAdmin()) {
            $ticketStats = Ticket::selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status');
            $ticketPriorities = Ticket::selectRaw('priority, COUNT(*) as total')->groupBy('priority')->pluck('total', 'priority');

            $ticketStat = [
                'New'      => $ticketStats['New'] ?? 0,
                'Open'     => $ticketStats['Open'] ?? 0,
                /*'Pending'  => $ticketStats['Pending'] ?? 0,
                'Resolved' => $ticketStats['Resolved'] ?? 0,*/
                'Closed'   => $ticketStats['Closed'] ?? 0,
                'Junk'   => $ticketStats['Junk'] ?? 0,
            ];

            $ticketPriority = [
                'Critical'  => $ticketPriorities['Critical'] ?? 0,
                'High'      => $ticketPriorities['High'] ?? 0,
                'Medium'    => $ticketPriorities['Medium'] ?? 0,
                'Low'       => $ticketPriorities['Low'] ?? 0,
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

            $ticketRecentActivities = Ticket::with(['assignedOwner'])->latest('updated_at')->take(10)->get();

            $tickets = Ticket::get();
            $newTickets = $tickets->where('status', 'New');
            $ticketsCount = $tickets->count();
            $ticketsOpenCount = $tickets->where('status', 'Open')->count();
            $ticketsNewCount = $tickets->where('status', 'New')->count();

            $users = User::get();
            $userActive = $users->where('status', 'New');
            $usersCount = $users->count();
            $usersActiveCount = $users->where('status', 'Active')->count();
            $usersInactiveCount = $users->where('status', 'Inactive')->count();

            return view('dashboard', compact('ticketStat', 'ticketPriority', 'ticketHours', 'ticketRecentActivities', 'newTickets', 'users', 'usersCount', 'usersActiveCount', 'usersInactiveCount', 'ticketsCount', 'ticketsNewCount', 'ticketsOpenCount'));

        }elseif (auth()->user()->isAgent()) {
            $ticketStats = Ticket::owner()->selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status');
            $ticketPriorities = Ticket::owner()->selectRaw('priority, COUNT(*) as total')->groupBy('priority')->pluck('total', 'priority');

            $ticketStat = [
                // 'New'      => $ticketStats['New'] ?? 0,
                'Open'     => $ticketStats['Open'] ?? 0,
                'Unresolved' => $ticketStats['Unresolved'] ?? 0,
                'Closed'   => $ticketStats['Closed'] ?? 0,
                'Junk'   => $ticketStats['Junk'] ?? 0,
            ];

            $ticketPriority = [
                'Critical'  => $ticketPriorities['Critical'] ?? 0,
                'High'      => $ticketPriorities['High'] ?? 0,
                'Medium'    => $ticketPriorities['Medium'] ?? 0,
                'Low'       => $ticketPriorities['Low'] ?? 0,
            ];

            $hours = collect(range(0, 23))->mapWithKeys(function ($hour) {
                return [sprintf('%02d:00', $hour) => 0];
            });

            $hourStats = Ticket::owner()->where('created_at', '>=', now()->subDays(30))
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

            $ticketRecentActivities = Ticket::owner()->with(['assignedOwner'])->latest('updated_at')->take(10)->get();

            $tickets = Ticket::owner()->get();
            $newTickets = $tickets->where('status', 'New');
            $ticketsCount = $tickets->count();
            $ticketsOpenCount = $tickets->where('status', 'Open')->count();
            $ticketsUnresolvedCount = $tickets->where('status', 'Unresolved')->count();
            $ticketsClosedCount = $tickets->where('status', 'Closed')->count();
            $ticketsJunkCount = $tickets->where('status', 'Junk')->count();

            return view('dashboard', compact('ticketStat', 'ticketPriority', 'ticketHours', 'ticketRecentActivities', 'newTickets', 'ticketsCount', 'ticketsOpenCount', 'ticketsUnresolvedCount', 'ticketsClosedCount', 'ticketsJunkCount'));

        }elseif (auth()->user()->isUser()) {
            $ticketStats = Ticket::mine()->selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status');
            $ticketPriorities = Ticket::mine()->selectRaw('priority, COUNT(*) as total')->groupBy('priority')->pluck('total', 'priority');

            $ticketMineStats = [
                'New'      => $ticketStats['New'] ?? 0,
                'Open'     => $ticketStats['Open'] ?? 0,
                'Unresolved' => $ticketStats['Resolved'] ?? 0,
                'Closed'   => $ticketStats['Closed'] ?? 0,
                'Junk'   => $ticketStats['Junk'] ?? 0,
            ];

            $ticketMinePriority = [
                'Critical'  => $ticketPriorities['Critical'] ?? 0,
                'High'      => $ticketPriorities['High'] ?? 0,
                'Medium'    => $ticketPriorities['Medium'] ?? 0,
                'Low'       => $ticketPriorities['Low'] ?? 0,
            ];

            $ticketsMineCount = $ticketStats->sum();
            $ticketsMineOpenCount = $ticketStats['Open'] ?? 0;
            $ticketsMineNewCount = $ticketStats['New'] ?? 0;

            $hours = collect(range(0, 23))->mapWithKeys(function ($hour) {
                return [sprintf('%02d:00', $hour) => 0];
            });

            $hourStats = Ticket::mine()->where('created_at', '>=', now()->subDays(30))->selectRaw('HOUR(created_at) as hour, COUNT(*) as total')->groupBy('hour')->pluck('total', 'hour');

            foreach ($hourStats as $hour => $total) {
                $hours[sprintf('%02d:00', $hour)] = $total;
            }

            $ticketMineHours = collect(range(0, 23))->mapWithKeys(function ($hour) use ($hourStats) {
                return [
                    sprintf('%02d:00', $hour) => $hourStats[$hour] ?? 0
                ];
            });

            $ticketRecentActivities = Ticket::mine()->latest('updated_at')->take(10)->get();

            return view('dashboard', compact('ticketMineStats', 'ticketMinePriority', 'ticketsMineCount', 'ticketsMineOpenCount', 'ticketsMineNewCount', 'ticketMineHours', 'ticketRecentActivities'));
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
