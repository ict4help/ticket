<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Services\TicketFilterService;
use App\Services\ArticleFilterService;
use App\Services\NoteFilterService;
use App\Services\CompanyFilterService;
use App\Models\Ticket;
use App\Models\Filter;
use App\Models\Article;
use App\Models\ArticleNote;
use App\Models\User;
use App\Models\Department;

class FiltersController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //

    }

    public function indexTicket(Request $request, TicketFilterService $ticketFilterService)
    {
        if (auth()->user()->isAdmin() || auth()->user()->isAgent()) {
            $ticketFilters = $ticketFilterService->ticketFilter($request->all());
            $users = User::agent()->orderBy('name')->get();
            $departments = Department::orderBy('name')->get();
            $ticketRecentActivities = Ticket::with(['assignedOwner'])->latest('updated_at')->take(10)->get();

            return view('filter.ticket', compact('ticketFilters', 'users', 'departments', 'ticketRecentActivities'));
        }elseif (auth()->user()->isUser()) {
            $ticketFilters = $ticketFilterService->ticketFilter($request->all());
            $users = User::mine()->orderBy('name')->get();
            $ticketRecentActivities = Ticket::with(['assignedOwner'])->latest('updated_at')->take(10)->get();

            return view('filter.ticket', compact('ticketFilters', 'users', 'ticketRecentActivities'));
        }
    }

    public function indexArticle(Request $request, ArticleFilterService $articleFilterService)
    {
        if (auth()->user()->isAdmin() || auth()->user()->isAgent()) {
            $articleFilters = $articleFilterService->articleFilter($request->all());
            $users = User::agent()->orderBy('name')->get();
            $articleRecentActivities = Article::orderBy('id', 'desc')->latest('updated_at')->take(10)->get();

            return view('filter.article', compact('articleFilters', 'users', 'articleRecentActivities'));

        }elseif (auth()->user()->isUser()) {
            $articleFilters = $articleFilterService->articleFilter($request->all());
            $users = User::mine()->orderBy('name')->get();
            $articleRecentActivities = Article::orderBy('id', 'desc')->latest('updated_at')->take(10)->get();

            return view('filter.article', compact('articleFilters', 'users', 'articleRecentActivities'));
        }
    }

    public function indexNote(Request $request, NoteFilterService $noteFilterService)
    {
        abort_unless(auth()->user()->isAdmin() OR auth()->user()->isAgent(), 403);

        $noteFilters = $noteFilterService->noteFilter($request->all());
        $users = User::agent()->orderBy('name')->get();
        $articleNotes = ArticleNote::orderBy('id', 'desc')->latest('updated_at')->take(10)->get();

        return view('filter.note', compact('noteFilters', 'users', 'articleNotes'));
    }

    public function indexCompany(Request $request, CompanyFilterService $companyFilterService)
    {
        abort_unless(auth()->user()->isAdmin() OR auth()->user()->isAgent(), 403);

        $companyFilters = $companyFilterService->companyFilter($request->all());
        $users = User::agent()->orderBy('name')->get();

        return view('filter.company', compact('companyFilters', 'users'));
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
        abort_unless(auth()->user()->isAdmin() OR auth()->user()->isAgent(), 403);

        $request->validate([
        'filter_name' => 'required|string|max:255',
        ]);

        Filter::create([            
            'name'       => $request->filter_name,
            'model'       => $request->model,
            'filters'    => $request->except(['_token', 'filter_name', 'model']),
            'created_by' => auth()->id(),
            'updated_by' => auth()->id(),
        ]);

        return redirect()->back()->with('success', 'Filter saved successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Filter $filter)
    {
        abort_unless(auth()->user()->isAdmin() OR auth()->user()->isAgent(), 403);

        abort_unless($filter->created_by === auth()->id(), 403);

        $request = new Request($filter->filters);

        return match ($filter->model) {
            'ticket' => $this->indexTicket($request, app(TicketFilterService::class)),
            'article' => $this->indexArticle($request, app(ArticleFilterService::class)),
            'note' => $this->indexNote($request, app(NoteFilterService::class)),
            'company' => $this->indexCompany($request, app(CompanyFilterService::class)),
            default => abort(404),
        };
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
    public function destroy(Filter $filter)
    {
        abort_unless(auth()->user()->isAdmin() OR auth()->user()->isAgent(), 403);
        
        abort_unless($filter->created_by === auth()->id(), 403);

        $filter->delete();

        return redirect()->route('dashboard.index')->with('success', __('Filter deleted successfully.'));
    }
}
