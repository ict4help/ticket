<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\ArticleService;
use App\Models\ArticleNote;
use App\Models\Article;


class ArticleNotesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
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
        // 1. Create the note first to get an ID
        $note = ArticleNote::create(['article_id' => $article->id]);

        // 2. Save the body to storage
        $path = ArticleService::saveNoteBody($ticket, $article, $note, $request->input('a_note'));

        // 3. Save the path in the database
        $note->update(['a_note' => $path]);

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
