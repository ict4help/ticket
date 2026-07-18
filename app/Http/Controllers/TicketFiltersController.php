<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Services\TicketFilterService;
use App\Models\Ticket;
use App\Models\TicketFilter;
use App\Models\Article;
use App\Models\User;

class TicketFiltersController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, TicketFilterService $ticketFilterService)
    {
        $ticketFilters = $ticketFilterService->tickets($request->all());

        $owners = User::where('role', 'Agent')->orderBy('name')->get();
        $recentActivities = Ticket::with(['assignedOwner'])->latest('updated_at')->take(10)->get();

        return view('ticketfilter.index', compact('ticketFilters', 'owners', 'recentActivities'));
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
        $request->validate([
        'name' => 'required|string|max:255',
        ]);

        TicketFilter::create([            
            'name'       => $request->name,
            'filters'    => $request->except(['_token', 'name']),
            'created_by' => auth()->id(),
            'updated_by' => auth()->id(),
        ]);

        return redirect()->route('ticketfilter.index')->with('success', 'Filter saved successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(TicketFilter $ticketfilter)
    {   
        // This way, an agent cannot open another agent's filter just by changing the ID in the URL.
        abort_unless($ticketfilter->created_by === auth()->id(), 403);

        $request = new Request($ticketfilter->filters);

        return app(TicketFiltersController::class)->index($request, app(TicketFilterService::class));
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
    public function destroy(TicketFilter $ticketfilter)
    {
        //
        abort_unless($ticketfilter->created_by === auth()->id(), 403);

        $ticketfilter->delete();

        return back()->with('success', 'Filter deleted successfully.');
    }
}
