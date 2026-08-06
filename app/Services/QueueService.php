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
        try {

            // $mailQueue = $article->mailQueue;

            // To make sure you are reading the latest state from the database
            $mailQueue = $article->mailQueue()->first();

            /*if (!$mailQueue || $mailQueue->status !== 'Pending') {
                return;
            }*/

            if (!$mailQueue) {
                Log::warning("Mail queue missing for article {$article->id}");
                return;
            }

            if ($mailQueue->status !== 'Pending') {
                Log::info("Mail queue skipped", ['article_id' => $article->id, 'status' => $mailQueue->status,]);
                return;
            }

            Mail::send(new ArticleMail($article));

            Log::info("_______________________________________");
            Log::info("Mail sent for Article ID:{$article->id} and T#{$article->ticket_number}");            

            Log::info("Mail Queue updated to Sent for Article ID:{$article->id} and T#{$article->ticket_number}");

            $mailQueue->delete();

            MailFlow::create([
                'article_id'    => $article->id,
                'status'   => 'Sent',
            ]);

            Log::info("Mail Flow created for Article ID:{$article->id} and T#{$article->ticket_number}");
            Log::info("_______________________________________");

        } catch (\Throwable $e) {

            $mailQueue->update([
                'status' => 'Error',
                'sent_at' => now(),
                'attempts' => $mailQueue->attempts + 1,
                'error' => $e->getMessage(),
            ]);

            Log::error('Mail send failed', [
                'article_id' => $article->id,
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            throw $e;
        }        
    }

    private function generateMessageId(): string
    {
        $domain = Str::after(
            AppSettingHelper::get()?->appemail ?? 'localhost',
            '@'
        );

        return sprintf(
            '<%s@%s>',
            Str::uuid(),
            strtolower($domain)
        );
    }
}