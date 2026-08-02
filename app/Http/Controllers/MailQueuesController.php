<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\QueueService;
use App\Models\MailQueue;
use App\Models\Article;

class MailQueuesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // $mailQueues we get from AppServiceProvider
        return view('mail_queue.index');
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
        $mailqueue = MailQueue::findOrFail($id);

        abort_unless(auth()->user()->isAdmin() || auth()->user()->isAgent(), 403);

        $article = Article::where('id', $mailqueue->article_id)->findOrFail($mailqueue->article_id);

        $article->update(['status' => 'Draft', 'updated_by' => auth()->id()]);

        $mailqueue->delete();

        return redirect()->back()->with('success', __('Record deleted successfully!'));
    }

    public function send(Article $article, QueueService $queueService)
    {
        abort_unless(auth()->user()->isAdmin() || auth()->user()->isAgent(), 403);

        $queueService->send($article);

        return back()->with('success', 'Email sent successfully.');
    }
}
