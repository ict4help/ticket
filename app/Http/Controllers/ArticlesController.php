<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Services\TicketService;
use App\Services\ArticleService;
use App\Http\Requests\UpdateArticleRequest;
use App\Models\Ticket;
use App\Models\Article;
use App\Models\ArticleNote;
use App\Models\Setting;
use App\Models\Customer;
use App\Models\Attachment;
use App\Models\MailQueue;

class ArticlesController extends Controller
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
    public function create(Request $request)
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
        if (auth()->user()->isAdmin() OR auth()->user()->isAgent()) {
            $article = Article::findOrFail($id);
        }else{
            $article = Article::mine()->findOrFail($id);
        }       

        $setting = Setting::first();
        $aFrom = $setting->email;
        $customers = Customer::orderBy('email')->get();

        $body = ArticleService::getBodyContent($article);
        $attachments = ArticleService::getAttachments($article);

        $articleNotes = ArticleNote::where('article_id',$article->id)->orderBy('id', 'desc')->get();

        return view('article.show', compact('article', 'aFrom', 'customers', 'body', 'attachments', 'articleNotes'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        if (auth()->user()->isAdmin() OR auth()->user()->isAgent()) {
            $article = Article::findOrFail($id);
        }else{
            $article = Article::mine()->findOrFail($id);
        }

        if ($article->created_by == '2') {
            return redirect()->back()->with('erroroops', __('Cannot be Edited since is sent by the Customer!'));
        }

        $setting = Setting::first();
        $aFrom = $setting->email;
        $customers = Customer::orderBy('email')->get();

        $body = ArticleService::getBodyContent($article);
        $attachments = ArticleService::getAttachments($article);

        $articleNotes = ArticleNote::where('article_id',$article->id)->orderBy('id', 'desc')->get();

        return view('article.edit', compact('article', 'aFrom', 'customers', 'body', 'attachments', 'articleNotes'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateArticleRequest $request, Article $article)
    {
        $data = $request->validated();
        $data['status'] = $request->action === 'Send' ? 'Send' : 'Draft';

        ArticleService::update(
            $article,
            $data,
            $request->file('attachments', [])
        );

        return redirect()->route('ticket.show', $article->ticket_id)->with('success', 'Article updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function download(Attachment $attachment)
    {
        return ArticleService::downloadAttachment($attachment);
    }

    public function reply(Article $article)
    {
        if ($article->ticket->status == 'New') {
            return redirect()->back()->with('erroroops', __('Cannot Reply. Take the Ownership by Locking the Ticket first!'));
        }
        elseif ($article->ticket->status == 'Closed') {
            return redirect()->back()->with('erroroops', __('Cannot Reply. The Ticket is Closed. Lock it first to Open!'));
        }
        elseif ($article->ticket->status == 'Junk') {
            return redirect()->back()->with('erroroops', __('Cannot Reply. The Ticket is Junk. Go to Ticket Menu and select Junk then Restore it!'));
        }

        $setting = Setting::first();
        $aFrom = $setting->email;
        $customers = Customer::orderBy('email')->get();
        $body = ArticleService::getBodyContent($article);
        $attachments = ArticleService::getAttachments($article);

        $articleNotes = ArticleNote::whereHas('article', function ($query) use ($article) {$query->where('id', $article);})->orderByDesc('id')->get();

        return view('article.create', ['ticket'  => $article->ticket, 'article' => $article, 'aFrom' => $aFrom, 'customers' => $customers, 'articleNotes' => $articleNotes]);
    }

    public function storeReply(Request $request, Article $article)
    {
        // Create a new Article in the Ticket
        $ticket = $article->ticket;
        $reply = $article;

        // Use &$ticket only if you need the created model after the transaction
        DB::transaction(function () use ($request, $ticket, $reply) {
            $path = ArticleService::saveBody($ticket, $request->a_body, (bool) $request->is_html);

            $newArticle = Article::create([
                'ticket_id'        => $ticket->id,
                'ticket_number'    => $ticket->ticket_number,

                'a_from'           => is_array($request->a_from) ? implode(',', $request->a_from) : $request->a_from,
                'a_to'             => is_array($request->a_to) ? implode(',', $request->a_to) : $request->a_to,
                'a_cc'             => is_array($request->a_cc) ? implode(',', $request->a_cc) : $request->a_cc,
                'a_bcc'            => is_array($request->a_bcc) ? implode(',', $request->a_bcc) : $request->a_bcc,

                'a_subject'        => $request->a_subject,
                'a_body'           => $path,

                'direction'        => 'Outgoing',
                'is_html'          => $request->boolean('is_html'),
                
                'message_id'       => Str::uuid().'@'.parse_url(config('app.url'), PHP_URL_HOST),
                'in_reply_to'      => $reply->message_id,
                'references'       => $reply->references ? trim($reply->references . ' ' . $reply->message_id) : $reply->message_id,

                'status'           => $request->action === 'Send'
                                        ? 'Send'
                                        : 'Draft',

                'mail_date'        => now(),

                'created_by'       => Auth::id(),
                'updated_by'       => Auth::id(),
            ]);

            // Attachment are handled here
            ArticleService::storeAttachments($newArticle, $request->file('attachments', []));

            if ($request->action === 'Send') {

                MailQueue::create([
                    'article_id'   => $newArticle->id,
                    'status'       => 'Pending',
                    'attempts'     => 0,
                    'available_at' => now(),
                    'sent_at' => now(),
                    'error' => '',
                ]);
            }
        });

        return redirect()->route('ticket.show', $ticket)->with('success', 'Article created successfully.');
    }
}
