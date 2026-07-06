<?php

namespace App\Services;

use App\Models\Article;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class MailService
{
    public function send(Article $article): void
    {
        $ticket = $article->ticket;

        // ultimul email din conversație
        $lastArticle = $ticket->articles()->whereNotNull('message_id')->latest('id')->first();

        $messageId = $this->generateMessageId();

        Mail::html($article->body, function ($message) use ($article, $ticket, $lastArticle, $messageId) {

            $message
                ->to($ticket->customer)
                ->subject($article->subject);

            $headers = $message->getHeaders();

            $headers->addTextHeader('Message-ID', $messageId);

            if ($lastArticle) {
                $headers->addTextHeader('In-Reply-To', $lastArticle->message_id);
                $headers->addTextHeader('References', $lastArticle->message_id);
            }
        });

        $article->update([
            'message_id' => trim($messageId, '<>'),
            'sent_at'    => now(),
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