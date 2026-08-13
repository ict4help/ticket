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
            $ticketActivities = Ticket::query()->selectRaw('DATE(updated_at) as date, owner, COUNT(*) as total')->with('assignedOwner:id,name')->where('updated_at', '>=', now()->subDays(6)->startOfDay())->whereNotNull('owner')->groupBy('date', 'owner')->orderBy('date')->get();
            $articleStatuses = Article::selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status');
            $articleDirections = Article::selectRaw('direction, COUNT(*) as total')->groupBy('direction')->pluck('total', 'direction');

            $junkCount = Ticket::onlyTrashed()->count();

            $ticketStat = [
                'New'      => $ticketStats['New'] ?? 0,
                'Open'     => $ticketStats['Open'] ?? 0,
                'Unresolved' => $ticketStats['Unresolved'] ?? 0,
                'Closed'   => $ticketStats['Closed'] ?? 0,
                'Junk'       => $junkCount,
            ];

            $ticketPriority = [
                'Critical'  => $ticketPriorities['Critical'] ?? 0,
                'High'      => $ticketPriorities['High'] ?? 0,
                'Medium'    => $ticketPriorities['Medium'] ?? 0,
                'Low'       => $ticketPriorities['Low'] ?? 0,
            ];

            $articleStatus = [
                'Received'  => $articleStatuses['Received'] ?? 0,
                'Draft'      => $articleStatuses['Draft'] ?? 0,
                'Send'    => $articleStatuses['Send'] ?? 0,
            ];

            $articleDirection = [
                'Incoming'  => $articleDirections['Incoming'] ?? 0,
                'Outgoing'      => $articleDirections['Outgoing'] ?? 0,
                'Internal'    => $articleDirections['Internal'] ?? 0,
            ];

            $activityDates = collect(range(6, 0))->map(fn ($i) => now()->subDays($i)->format('Y-m-d'));
            $activityOwners = $ticketActivities
                ->map(fn ($item) => [
                    'id' => $item->owner,
                    'name' => $item->assignedOwner?->name ?? __('Unassigned'),
                ])
                ->unique('id')
                ->values();
            $activityDatasets = $activityOwners->map(function ($owner) use ($ticketActivities, $activityDates) {
                return [
                    'label' => $owner['name'],
                    'data' => $activityDates->map(function ($date) use ($ticketActivities, $owner) {
                        return $ticketActivities->where('date', $date)->where('owner', $owner['id'])->sum('total');
                    })->values(),
                ];
            });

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
            $newTickets = (clone $tickets)->where('status', 'New');
            $ticketsCount = (clone $tickets)->count();
            $ticketsNewCount = (clone $tickets)->where('status', 'New')->count();
            $ticketsOpenCount = (clone $tickets)->where('status', 'Open')->count();
            $ticketsUnresolvedCount = (clone $tickets)->where('status', 'Unresolved')->count();
            $ticketsClosedCount = (clone $tickets)->where('status', 'Closed')->count();
            // $ticketsJunkCount = (clone $tickets)->onlyTrashed()->where('status', 'Junk')->count();
            // We use Ticket because onlyTrashed, withTrashed does not exist in the collection get() - we can use $query = Ticket::query(); then (clone $query)->onlyTrashed()...
            $ticketsJunkCount = $junkCount;

            $users = User::get();
            $userActive = (clone $users)->where('status', 'New');
            $usersCount = (clone $users)->count();
            $usersActiveCount = (clone $users)->where('status', 'Active')->count();
            $usersInactiveCount = (clone $users)->where('status', 'Inactive')->count();

            return view('dashboard', compact('ticketStat', 'ticketPriority', 'ticketActivities', 'activityDates', 'activityDatasets', 'articleStatus', 'articleDirection', 'ticketHours', 'ticketRecentActivities', 'newTickets', 'ticketsCount', 'ticketsNewCount', 'ticketsOpenCount', 'ticketsUnresolvedCount', 'ticketsClosedCount', 'ticketsJunkCount', 'users', 'usersCount', 'usersActiveCount', 'usersInactiveCount'));

        }elseif (auth()->user()->isAgent()) {
            $ticketStats = Ticket::owner()->selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status');
            $ticketPriorities = Ticket::owner()->selectRaw('priority, COUNT(*) as total')->groupBy('priority')->pluck('total', 'priority');
            $ticketActivities = Ticket::query()->owner()->selectRaw('DATE(updated_at) as date, owner, COUNT(*) as total')->with('assignedOwner:id,name')->where('updated_at', '>=', now()->subDays(6)->startOfDay())->whereNotNull('owner')->groupBy('date', 'owner')->orderBy('date')->get();
            $articleStatuses = Article::mine()->selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status');
            $articleDirections = Article::mine()->selectRaw('direction, COUNT(*) as total')->groupBy('direction')->pluck('total', 'direction');

            $ticketsJunkCount = Ticket::owner()->onlyTrashed()->count();

            $ticketStat = [
                // 'New'      => $ticketStats['New'] ?? 0,
                'Open'     => $ticketStats['Open'] ?? 0,
                'Unresolved' => $ticketStats['Unresolved'] ?? 0,
                'Closed'   => $ticketStats['Closed'] ?? 0,
                'Junk'   => $ticketsJunkCount
            ];

            $ticketPriority = [
                'Critical'  => $ticketPriorities['Critical'] ?? 0,
                'High'      => $ticketPriorities['High'] ?? 0,
                'Medium'    => $ticketPriorities['Medium'] ?? 0,
                'Low'       => $ticketPriorities['Low'] ?? 0,
            ];

            $articleStatus = [
                'Received'  => $articleStatuses['Received'] ?? 0,
                'Draft'      => $articleStatuses['Draft'] ?? 0,
                'Send'    => $articleStatuses['Send'] ?? 0,
            ];

            $articleDirection = [
                'Incoming'  => $articleDirections['Incoming'] ?? 0,
                'Outgoing'      => $articleDirections['Outgoing'] ?? 0,
                'Internal'    => $articleDirections['Internal'] ?? 0,
            ];

            $activityDates = collect(range(6, 0))->map(fn ($i) => now()->subDays($i)->format('Y-m-d'));
            $activityOwners = $ticketActivities
                ->map(fn ($item) => [
                    'id' => $item->owner,
                    'name' => $item->assignedOwner?->name ?? __('Unassigned'),
                ])
                ->unique('id')
                ->values();
            $activityDatasets = $activityOwners->map(function ($owner) use ($ticketActivities, $activityDates) {
                return [
                    'label' => $owner['name'],
                    'data' => $activityDates->map(function ($date) use ($ticketActivities, $owner) {
                        return $ticketActivities->where('date', $date)->where('owner', $owner['id'])->sum('total');
                    })->values(),
                ];
            });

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

            $tickets = Ticket::owner();
            $newTickets = (clone $tickets)->where('status', 'New')->get();
            $ticketsCount = (clone $tickets)->count();
            $ticketsNewCount = (clone $tickets)->where('status', 'New')->count();
            $ticketsOpenCount = (clone $tickets)->where('status', 'Open')->count();
            $ticketsUnresolvedCount = (clone $tickets)->where('status', 'Unresolved')->count();
            $ticketsClosedCount = (clone $tickets)->where('status', 'Closed')->count();
            $ticketsJunkCount = $ticketsJunkCount;

            return view('dashboard', compact('ticketStat', 'ticketPriority', 'ticketActivities', 'activityDates', 'activityDatasets', 'articleStatus', 'articleDirection', 'ticketHours', 'ticketRecentActivities', 'newTickets', 'ticketsCount', 'ticketsNewCount', 'ticketsOpenCount', 'ticketsUnresolvedCount', 'ticketsClosedCount', 'ticketsJunkCount'));

        }elseif (auth()->user()->isUser()) {
            $ticketStats = Ticket::mine()->selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status');
            $ticketPriorities = Ticket::mine()->selectRaw('priority, COUNT(*) as total')->groupBy('priority')->pluck('total', 'priority');
            $articleStatuses = Article::mine()->selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status');
            $articleDirections = Article::mine()->selectRaw('direction, COUNT(*) as total')->groupBy('direction')->pluck('total', 'direction');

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

            $articleMineStatus = [
                'Received'  => $articleStatuses['Received'] ?? 0,
                'Draft'      => $articleStatuses['Draft'] ?? 0,
                'Send'    => $articleStatuses['Send'] ?? 0,
            ];

            $articleMineDirections = [
                'Incoming'  => $articleDirections['Incoming'] ?? 0,
                'Outgoing'      => $articleDirections['Outgoing'] ?? 0,
                'Internal'    => $articleDirections['Internal'] ?? 0,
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

            return view('dashboard', compact('ticketMineStats', 'ticketMinePriority', 'articleMineStatus', 'articleMineDirections', 'ticketsMineCount', 'ticketsMineOpenCount', 'ticketsMineNewCount', 'ticketMineHours', 'ticketRecentActivities'));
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
