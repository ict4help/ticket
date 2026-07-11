<?php

namespace App\Services;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use App\Mail\ArticleMail;
use App\Models\MailQueue;
use App\Models\MailFlow;
use App\Models\Article;

class QueueService
{
    public function send(Article $article): void
    {    
        $mailQueue = $article->mailQueue;

        if (!$mailQueue || $mailQueue->status !== 'Pending') {
            abort_if(!$mailQueue || $mailQueue->status !== 'Pending', 403);
        }

        Mail::send(new ArticleMail($article));

        Log::info("Mail sent for Article ID:{$article->id} and T#{$article->ticket_number}");

        MailFlow::create([
            'article_id'    => $article->id,
            'status'   => 'Sent',
        ]);

        $mailQueue->update([
            'status' => 'Sent',
            'sent_at' => now(),
            'attempts' => $mailQueue->attempts + 1,
            'error' => null,
        ]);
    }

    private function generateMessageId(): string
    {
        return sprintf(
            '<%s@%s>',
            Str::uuid(),
            parse_url(config('app.url'), PHP_URL_HOST) ?: 'localhost'
        );
    }
}