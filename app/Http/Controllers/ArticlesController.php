<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Helpers\EmailHelper;
use App\Services\TicketService;
use App\Services\ArticleService;
use App\Http\Requests\UpdateArticleRequest;
use App\Models\Ticket;
use App\Models\Article;
use App\Models\ArticleNote;
use App\Models\Setting;
use App\Models\Attachment;
use App\Models\MailQueue;
use App\Models\User;

class ArticlesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        if (auth()->user()->isAdmin()) {
            $articlesQuery = Article::query();
            $articles = (clone $articlesQuery)->latest('updated_at')->take(100)->get();
            $articleRecentActivities = (clone $articlesQuery)->latest('updated_at')->take(10)->get();
        }else{
            $articlesMine = Article::mine();        
            $articles = $articlesMine->get();
            $articleRecentActivities = (clone $articlesMine)->latest('updated_at')->take(10)->get();
        }        

        return view('article.index', compact('articles', 'articleRecentActivities'));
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
        if (auth()->user()->isAdmin() || auth()->user()->isAgent()) {
            $article = Article::withTrashed()->findOrFail($id);
        }
        elseif (auth()->user()->isUser()) {
            $article = Article::mine()->withTrashed()->findOrFail($id);
        }

        $setting = Setting::first();
        $aFrom = $setting->appemail;
        $customers = User::orderBy('email')->get();

        $body = ArticleService::getBodyContent($article);

        $ticket = Ticket::findOrFail($article->ticket_id);
        $attachments = ArticleService::getArticleAttachments($article);

        $articleNotes = ArticleNote::where('article_id',$article->id)->orderBy('id', 'desc')->get();

        return view('article.show', compact('article', 'aFrom', 'customers', 'body', 'ticket', 'attachments', 'articleNotes'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        // Article should be Edited only by Admin or Agent
        abort_unless(auth()->user()->isAdmin() || auth()->user()->isAgent(), 403);

        $article = Article::mine()->withTrashed()->findOrFail($id);

        if ($article->created_by == '2') {
            return redirect()->back()->with('erroroops', __('Cannot be Edited since is sent by the Customer!'));
        }

        abort_unless($article->created_by === auth()->id(), 403);

        $setting = Setting::first();
        $customers = User::orderBy('email')->get();

        $body = ArticleService::getBodyContent($article);

        $ticket = Ticket::findOrFail($article->ticket_id);
        $attachments = ArticleService::getArticleAttachments($article);

        $articleNotes = ArticleNote::where('article_id',$article->id)->orderBy('id', 'desc')->get();

        return view('article.edit', compact('article', 'customers', 'body', 'ticket', 'attachments', 'articleNotes'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateArticleRequest $request, Article $article)
    {
        // Article should be Updated only by Admin or Agent
        abort_unless(auth()->user()->isAdmin() || auth()->user()->isAgent(), 403);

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
        $article = Article::findOrFail($id);

        if ($article->created_by = auth()->id()) {

            $emailqueue = MailQueue::where('article_id', $article->id)->first();

            abort_unless($article->created_by === auth()->id(), 403);

            if ($article->created_by !== auth()->id()) {
                return redirect()->back()->with('erroroops', 'Cannot be Deleted since is not created by you!');
            }

            if ($emailqueue) {
                return redirect()->back()->with('erroroops', __('The Article cannot be Deleted since is waiting to be sent in MailQueue.!'));
            }

            if ($article->status === 'Send') {
                return redirect()->back()->with('erroroops', __('The Article cannot be Deleted since is Sent! Make it as Draft first'));
            }

            $article->delete(); //We use softdelete, so not real deletion

            return redirect()->back()->with('success', 'Article deleted successfully.');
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
            $entries = Article::mine()->whereIn('id', $request->input('ids'))->get();

            foreach ($entries as $entry) {
                $entry->delete(); //We use softdelete, so not real deletion
            }
        }
    }

    public function restore(Article $article)
    {
        // Only Admin and Agent should Restore
        abort_unless(auth()->user()->isAdmin() || auth()->user()->isAgent(), 403);

        $article->restore();

        return back()->with('success', 'Article restored.');
    }

    public function download(Attachment $attachment)
    {
        return ArticleService::downloadAttachment($attachment);
    }

    public function reply(Article $article)
    {
        if (auth()->user()->isAdmin() || auth()->user()->isAgent()) {
            if ($article->direction == 'Outgoing') {
                return redirect()->back()->with('erroroops', __('Cannot Reply. The Article is created by an Agent for Outgoing!'));
            }
            elseif ($article->status == 'Send') {
                return redirect()->back()->with('erroroops', __('Cannot Reply. The Article is waiting to be Sent!'));
            }
            elseif ($article->ticket->status == 'New') {
                return redirect()->back()->with('erroroops', __('Cannot Reply. Take the Ownership by Locking the Ticket first!'));
            }
            elseif ($article->ticket->status == 'Closed') {
                return redirect()->back()->with('erroroops', __('Cannot Reply. The Ticket is Closed. Lock it first to Open!'));
            }
            elseif ($article->ticket->status == 'Junk') {
                return redirect()->back()->with('erroroops', __('Cannot Reply. The Ticket is Junk. Go to Filter Menu and select Only Deleted then Restore it!'));
            }
        }elseif(auth()->user()->isUser()) {            
            if ($article->direction == 'Outgoing') {
                return redirect()->back()->with('erroroops', __('Cannot Reply. The Article is created by an Agent for Outgoing!'));
            }
            elseif ($article->ticket->created_by !== auth()->user()->id) {
                return redirect()->back()->with('erroroops', __('Cannot Reply. The Ticket is not created by you!'));
            }
            elseif ($article->status == 'Send') {
                return redirect()->back()->with('erroroops', __('Cannot Reply. The Article is waiting to be Sent!'));
            }
            elseif ($article->ticket->status == 'New') {
                return redirect()->back()->with('erroroops', __('Cannot Reply. Take the Ownership by Locking the Ticket first!'));
            }
            elseif ($article->ticket->status == 'Closed') {
                return redirect()->back()->with('erroroops', __('Cannot Reply. The Ticket is Closed. Lock it first to Open!'));
            }
            elseif ($article->ticket->status == 'Junk') {
                return redirect()->back()->with('erroroops', __('Cannot Reply. The Ticket is Junk. Go to Filter Menu and select Only Deleted then Restore it!'));
            }
        }        

        $setting = Setting::first();
        $customers = User::orderBy('email')->get();
        $body = ArticleService::getBodyContent($article);
        $attachments = ArticleService::getArticleAttachments($article);

        $articleNotes = ArticleNote::whereHas('article', function ($query) use ($article) {$query->where('id', $article);})->orderByDesc('id')->get();

        return view('article.create', ['ticket'  => $article->ticket, 'article' => $article, 'customers' => $customers, 'articleNotes' => $articleNotes]);
    }

    public function storeReply(UpdateArticleRequest $request, Article $article)
    {
        $data = $request->validated();

        // Create a new Article in the Ticket
        $ticket = $article->ticket;
        $reply = $article;        

        // Use &$ticket only if you need the created model after the transaction
        DB::transaction(function () use ($request, $ticket, $reply) {
            $path = ArticleService::saveBody($ticket, $request->a_body);

            $newArticle = Article::create([
                'ticket_id'        => $ticket->id,
                'ticket_number'    => $ticket->ticket_number,

                'a_from'            => EmailHelper::implodeIfArray($request->a_from),
                'a_to'              => EmailHelper::implodeIfArray($request->a_to),
                'a_cc'              => EmailHelper::implodeIfArray($request->a_cc),
                'a_bcc'             => EmailHelper::implodeIfArray($request->a_bcc),

                'a_subject'        => $request->a_subject,
                'a_body'           => $path,

                'direction'        => 'Outgoing',
                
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
                    'sent_at'      => now(),
                    'error'        => '',
                    'created_by'   => Auth::id(),
                ]);
            }
        });

        return redirect()->route('ticket.show', $ticket)->with('success', 'Article created successfully.');
    }
}
