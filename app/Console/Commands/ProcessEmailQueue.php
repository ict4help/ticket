<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use App\Services\QueueService;
use App\Models\MailQueue;
use App\Models\MailFlow;

class ProcessEmailQueue extends Command
{
    protected $signature = 'mail:process-queue';

    protected $description = 'Process mail queue with rate limiting';

    public function handle(QueueService $queueService): int
    {
        // 1. RATE LIMIT CHECK (global 60/min) Count emails sent in the last minute
        $sentInLastMinute = MailQueue::where('status', 'Sent')
            ->where('sent_at', '>=', now()->subMinute())
            ->count();

        // If you have already sent 60 emails
        if ($sentInLastMinute >= 60) {
            Log::info("_______________________________________");
            Log::info("Mail queue paused: 60 emails sent in the last minute.");
            Log::info("_______________________________________");
            return self::SUCCESS;            
        }

        // Calculate how many emails you are allowed to send
        $availableSlots = 60 - $sentInLastMinute;

        // 2. BATCH SIZE (max 10 per run) Limit the batch to a maximum of 10
        $limit = min(10, $availableSlots);
        Log::info("_______________________________________");
        Log::info("Mail queue rate limit", ['sent_last_minute' => $sentInLastMinute, 'available_slots' => $availableSlots, 'batch_limit' => $limit,]);
        Log::info("_______________________________________");

        if ($limit <= 0) {
            Log::info("_______________________________________");
            Log::info('Mail queue skipped: rate limit reached (60 emails/minute).');
            Log::info("_______________________________________");
            return self::SUCCESS;
        }

        // 3. FETCH JOBS SAFELY
        $jobs = DB::transaction(function () use ($limit) {

            $jobs = MailQueue::where('status', 'Pending')
                ->where(function ($q) {
                    $q->whereNull('available_at')
                      ->orWhere('available_at', '<=', now());
                })
                ->orderBy('id')
                ->limit($limit)
                ->lockForUpdate()
                ->get();

            // dd($jobs);

            // mark as sending immediately (anti double-processing)
            foreach ($jobs as $job) {
                $job->update([
                    'status' => 'Sending',
                ]);
            }                        
            return $jobs;            
        });

        // 4. PROCESS EMAILS OUTSIDE TRANSACTION
        foreach ($jobs as $job) {
            try {
                $queueService->send($job->article);
            } catch (\Throwable $e) {

                $attempts = $job->attempts + 1;

                $job->update([
                    'attempts'     => $attempts,
                    'status'       => $attempts >= 5 ? 'Failed' : 'Pending',
                    'error'        => $e->getMessage(),
                    'available_at' => now()->addMinutes(1),
                ]);
            }

            Log::info("_______________________________________");
            Log::info('Mail sent with success.');
            MailFlow::create([
                    'article_id'    => $job->article->id,
                    'status'   => 'Sent',
                ]);
            Log::info("MailFlow created for Article ID:{$job->article->id} and T#{$job->article->ticket_number}");
            Log::info("_______________________________________");
        }

        return self::SUCCESS;        
    }
}