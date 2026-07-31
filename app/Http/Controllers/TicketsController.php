<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Helpers\EmailHelper;
use App\Services\TicketService;
use App\Services\ArticleService;
use App\Models\MailQueue;
use App\Models\Ticket;
use App\Models\Filter;
use App\Models\Article;
use App\Models\ArticleNote;
use App\Models\Customer;
use App\Models\Setting;
use App\Models\User;

class TicketsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        if (auth()->user()->isAdmin() || auth()->user()->isAgent()) {
            $tickets = Ticket::get();
            $newTickets = $tickets->where('status', 'New');
            $myTickets = Ticket::owner();
            $myOpenTickets = (clone $myTickets)->where('status', 'Open')->get();
            $myOpenTicketsCount = (clone $myTickets)->where('status', 'Open')->count();
            $myUnresolvedTicketsCount = (clone $myTickets)->where('status', 'Unresolved')->count();
            $myClosedTicketsCount = (clone $myTickets)->where('status', 'Closed')->count();
            $myJunkTicketsCount = (clone $myTickets)->onlyTrashed()->count();
            $ticketRecentActivities = (clone $myTickets)->latest('updated_at')->take(10)->get();

            // dd($myJunkTicketsCount);

            return view('ticket.index', compact('newTickets', 'myOpenTickets', 'myOpenTicketsCount', 'myUnresolvedTicketsCount', 'myClosedTicketsCount', 'myJunkTicketsCount', 'ticketRecentActivities'));

        }elseif(auth()->user()->isUser()) {
            $tickets = Ticket::mine();
            $userTickets = (clone $tickets)->get();
            $ticketRecentActivities = (clone $tickets)->latest('updated_at')->take(10)->get();

            return view('ticket.index', compact('userTickets', 'ticketRecentActivities'));
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $setting = Setting::first();
        $aFrom = $setting->appemail;
        $customers = Customer::orderBy('email')->get();

        return view('ticket.create', compact('aFrom', 'customers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        // If return null because the user doesn not fill up with data we have to eliminate the null value and the spaces...
        $request->merge([
            'a_cc' => array_values(array_filter(
                array_map('trim', $request->input('a_cc', []))
            )),
            'a_bcc' => array_values(array_filter(
                array_map('trim', $request->input('a_bcc', []))
            )),
        ]);
        $request->validate([
            'title'      => 'required|string|max:255',
            'priority'   => 'required|string',
            'customer'   => 'nullable|integer',
            'owner'      => 'nullable|integer',

            'a_from'     => 'nullable|email',
            'a_to'       => 'nullable|array|max:1',
            'a_to.*'     => 'email',

            'a_cc'       => 'nullable|array',
            'a_cc.*'     => 'email',

            'a_bcc'      => 'nullable|array',
            'a_bcc.*'    => 'email',

            'a_subject'  => 'nullable|string|max:255',
            'a_body'     => 'required|string',
            'is_html'    => 'nullable|boolean',
        ]);

        

        // Use &$ticket only if you need the created model after the transaction
        DB::transaction(function () use ($request, &$ticket) {

            $ticket = Ticket::create([
                'ticket_number'            => TicketService::generateTicketNumber(),
                'status'                   => $request->action === 'Send' ? 'Open' : 'Open',
                'priority'                 => $request->priority,
                'title'                    => $request->title,
                'customer'                 => EmailHelper::implodeIfArray($request->a_to),
                'owner'                    => $request->owner,
                'created_by'               => Auth::id(),
                'updated_by'               => Auth::id(),
            ]);

            $path = TicketService::saveBody($ticket, $request->a_body, (bool) $request->is_html);

            $article = Article::create([
                'ticket_id'        => $ticket->id,
                'ticket_number'    => $ticket->ticket_number,

                'a_from'            => EmailHelper::implodeIfArray($request->a_from),
                'a_to'              => EmailHelper::implodeIfArray($request->a_to),
                'a_cc'              => EmailHelper::implodeIfArray($request->a_cc),
                'a_bcc'             => EmailHelper::implodeIfArray($request->a_bcc),

                'a_subject'        => $request->a_subject,
                'a_body'           => $path,

                'direction'        => 'Outgoing',
                'is_html'          => $request->boolean('is_html'),

                'message_id'       => Str::uuid().'@'.parse_url(config('app.url'), PHP_URL_HOST),

                'status'           => $request->action === 'Send' ? 'Send' : 'Draft',

                'mail_date'        => now(),

                'created_by'       => Auth::id(),
                'updated_by'       => Auth::id(),
            ]);

            // Attachment are handled here
            TicketService::saveAttachments($ticket, $article, $request->file('attachments', []));

            if ($request->action === 'Send') {

                MailQueue::create([
                    'article_id'   => $article->id,
                    'status'       => 'Pending',
                    'attempts'     => 0,
                    'available_at' => now(),
                    'sent_at' => now(),
                    'error' => '',
                    'created_by'   => Auth::id(),
                ]);
            }

            // Create Customers from email
            $emails = collect([
                ...($request->a_to ?? []),
                ...($request->a_cc ?? []),
                ...($request->a_bcc ?? []),
            ])
                ->filter()
                ->map(fn ($email) => strtolower(trim($email)))
                ->unique();

            foreach ($emails as $email) {
                Customer::firstOrCreate(
                    ['email' => $email],
                    [
                        'company_id' => 0,
                        'name' => Str::headline(Str::before($email, '@')),
                        'created_by'    => Auth::id(),
                        'updated_by'    => Auth::id(),
                    ]
                );
            }
        });

        //We retunr to the ticket index, is easier for the user to follow the created ticket, instead land on the articles and get confused.
        return redirect()->route('ticket.index')->with('success', 'Ticket created successfully.');
        // return redirect()->route('ticket.show', $ticket)->with('success', 'Ticket created successfully.');

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        if (auth()->user()->isAdmin() OR auth()->user()->isAgent()) {
            $ticket = Ticket::withTrashed()->findOrFail($id);
        }else{
            $ticket = Ticket::mine()->withTrashed()->findOrFail($id);
        }

        $statUsers = User::selectRaw("
            COUNT(*) as total,
            SUM(CASE WHEN status = 'Active' THEN 1 ELSE 0 END) as active,
            SUM(CASE WHEN status = 'Inactive' THEN 1 ELSE 0 END) as inactive
        ")->first();

        $statTickets = Ticket::notJunk()->selectRaw("
            COUNT(*) as total,
            SUM(CASE WHEN status = 'New' THEN 1 ELSE 0 END) as new,
            SUM(CASE WHEN status = 'Open' THEN 1 ELSE 0 END) as open
        ")->first(); 

        $articles = Article::where('ticket_id', $ticket->id)->get();

        $articleNotes = ArticleNote::whereHas('article', function ($query) use ($ticket) {$query->where('ticket_id', $ticket->id);})->orderByDesc('id')->get();

        $attachments = ArticleService::getAllTicketAttachments($ticket);

        return view('ticket.show', compact('ticket', 'articles', 'articleNotes', 'attachments'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        if (auth()->user()->isAdmin() OR auth()->user()->isAgent()) {
            $ticket = Ticket::notJunk()->findOrFail($id);
        }else{
            $ticket = Ticket::mine()->notJunk()->findOrFail($id);
        }

        if ($ticket->created_by == '2') {
            return redirect()->back()->with('erroroops', __('Cannot be Edited since is sent by the Customer!'));
        }

        abort_unless($ticket->created_by === auth()->id(), 403);

        $customers = Customer::orderBy('name', 'asc')->get();

        $articleNotes = ArticleNote::whereHas('article', function ($query) use ($ticket) {$query->where('ticket_id', $ticket->id);})->orderByDesc('id')->get();

        $attachments = ArticleService::getAllTicketAttachments($ticket);

        return view('ticket.edit', compact('ticket', 'customers', 'articleNotes', 'attachments'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $ticket = Ticket::findOrFail($id);

        // $ticket->update($request->only(['title', 'owner', 'status' => 'Open', 'priority']));

        $ticket->update([
            ...$request->only(['title', 'owner', 'priority']),
            'status' => 'Open',
        ]);

        return redirect()->route('ticket.index')->with('success', 'Record updated!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $ticket = Ticket::mine()->findOrFail($id);

        abort_unless($ticket->created_by === auth()->id(), 403);

        if ($ticket->created_by !== auth()->id()) {
            return redirect()->route('ticket.index')->with('erroroops', 'Cannot be Deleted since is not created by you!');
        }

        $ticket->delete(); //We use softdelete, so not real deletion

        $ticket->update([
            'status' => 'Junk',
        ]);

        return redirect()->route('ticket.index')->with('success', 'Record updated status to Junk!');
    }

    /**
     * Delete all selected at once.
     *
     * @param Request $request
     */
    public function massDestroy(Request $request)
    {
        if ($request->input('ids')) {
            $entries = Ticket::mine()->whereIn('id', $request->input('ids'))->get();

            foreach ($entries as $entry) {
                $entry->delete(); //We use softdelete, so not real deletion
            }
        }
    }

    public function list(Request $request)
    {
        $query = Ticket::query();

        if ($request->status === 'Junk') {
            $query->onlyTrashed()->where('status', 'Junk');
        } elseif ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->owner === 'me') {
            $query->where('owner', auth()->id());
        }

        if ($request->createdBy === 'me') {
            $query->where('created_by', auth()->id());
        }

        $tickets = $query->orderByDesc('id')->get();

        return view('ticket.status', ['tickets' => $tickets, 'status' => $request->status]);
    }

    public function openTicket(Ticket $ticket){
        //
        $ticket->update([
            'status' => 'Open',
            'owner' => auth()->id(),
        ]);

        return back();
    }

    public function newTicket(Ticket $ticket){
        //
        $ticket->update([
            'status' => 'New',
            'owner' => '2',
        ]);

        // return back();
        return redirect()->route('ticket.index')->with('success', 'Record updated status to New!'); 
    }

    public function uresolveTicket(Ticket $ticket){
        //
        $ticket->update([
            'status' => 'Unresolved',
        ]);

        // return back();
        return redirect()->route('ticket.index')->with('success', 'Record updated status to Unresolved!');
    }

    public function closeTicket(Ticket $ticket){
        //
        $ticket->update([
            'status' => 'Closed',
        ]);

        // return back();
        return redirect()->route('ticket.index')->with('success', 'Record updated status to Closed!');
    }

    public function restore(Ticket $ticket)
    {
        $ticket->update([
            'status' => 'Open',
            'deleted_at' => null,
        ]);

        return back()->with('success', 'Ticket restored.');
    }
}
