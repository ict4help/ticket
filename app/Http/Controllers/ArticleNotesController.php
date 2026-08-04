<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\ArticleService;
use App\Models\ArticleNote;
use App\Models\Ticket;
use App\Models\Article;


class ArticleNotesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $notesMine = ArticleNote::mine();
        $articleNotes = $notesMine->latest('updated_at')->take(10)->get();
        $notes = $notesMine->get();

        return view('note.index', compact('notes', 'articleNotes'));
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
    public function store(Request $request, Ticket $ticket, Article $article)
    {
        // Note should be Created and Saved only by Admin or Agent since is Internal chat
        abort_unless(auth()->user()->isAdmin() || auth()->user()->isAgent(), 403);

        $ticket = Ticket::where('id', $request->ticketID)->first();
        $article = Article::where('ticket_id', $request->ticketID)->first();
        $note = $request->input('a_note');
        
        // 1. Create the note first to get an ID
        $noteDB = ArticleNote::create(['article_id' => $request->articleID, 'a_note' => $note, 'created_by' => auth()->id(), 'updated_by' => auth()->id()]);

        // 2. Save the body to storage
        $path = ArticleService::saveNoteBody($ticket, $article, $note);

        // 3. Save the path in the database
        $noteDB->update(['a_note' => $path]);

        return back()->with('success', 'Note added successfully.');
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
        // Note should be Updated only by Admin or Agent since is Internal chat
        abort_unless(auth()->user()->isAdmin() || auth()->user()->isAgent(), 403);
        
        $request->validate([
            'a_note' => 'required|string',
        ]);

        $note = ArticleNote::findOrFail($id);

        $article = $note->article;
        $ticket = $article->ticket;

        // Salvează conținutul în Storage
        $path = ArticleService::saveNoteBody($ticket, $article, $request->a_note);

        // Actualizează calea în baza de date
        $note->update(['a_note' => $path, 'updated_by' => auth()->id(),]);

        return back()->with('success', 'Note updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //        
        $note = ArticleNote::findOrFail($id);
        
        if ($note->created_by = auth()->id()) {
            $note->delete(); //We use softdelete, so not real deletion

            return redirect()->back()->with('success', 'Record deleted!');
        }else{
            return redirect()->back()->with('erroroops', 'Cannot Delete since is not Created by you!');
        }
    }

    /**
     * Delete all selected at once.
     *
     * @param Request $request
     */
    public function massDestroy(Request $request)
    {
        if ($request->input('ids')) {
            $entries = ArticleNote::mine()->whereIn('id', $request->input('ids'))->get();

            foreach ($entries as $entry) {
                $entry->delete(); //We use softdelete, so not real deletion
            }
        }
    }

    public function restore(ArticleNote $note)
    {
        // Only Admin and Agent should Restore
        abort_unless(auth()->user()->isAdmin() || auth()->user()->isAgent(), 403);
        
        $note->restore();

        return back()->with('success', 'Note restored.');
    }
}
