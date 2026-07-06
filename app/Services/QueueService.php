<?php

namespace App\Services;

use App\Models\Article;
use App\Models\MailQueue;

class QueueService
{
    public function queue(Article $article): MailQueue
    {
        // marchează articolul
        $article->update([
            'mail_status' => 'queued',
        ]);

        // creează job în coadă
        return MailQueue::create([
            'article_id' => $article->id,
            'status'      => 'pending',
            'attempts'    => 0,
            'available_at'=> now(),
        ]);
    }
}