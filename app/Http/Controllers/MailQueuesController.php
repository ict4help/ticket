<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\QueueService;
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
    }

    public function send(Article $article, QueueService $queueService)
    {
        $queueService->send($article);

        return back()->with('success', 'Email sent successfully.');
    }
}
