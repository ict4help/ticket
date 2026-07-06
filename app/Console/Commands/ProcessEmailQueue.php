<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Services\MailService;
use App\Models\MailQueue;

class ProcessEmailQueue extends Command
{
    protected $signature = 'mail:process-queue';

    protected $description = 'Process mail queue with rate limiting';

    public function handle(MailService $mailService): int
    {
        // 1. RATE LIMIT CHECK (global 60/min)
        $sentInLastMinute = MailQueue::where('status', 'sent')
            ->where('sent_at', '>=', now()->subMinute())
            ->count();

        if ($sentInLastMinute >= 60) {
            return self::SUCCESS;
        }

        $availableSlots = 60 - $sentInLastMinute;

        // 2. BATCH SIZE (max 10 per run)
        $limit = min(10, $availableSlots);

        if ($limit <= 0) {
            return self::SUCCESS;
        }

        // 3. FETCH JOBS SAFELY
        $jobs = DB::transaction(function () use ($limit) {

            $jobs = MailQueue::where('status', 'pending')
                ->where(function ($q) {
                    $q->whereNull('available_at')
                      ->orWhere('available_at', '<=', now());
                })
                ->orderBy('id')
                ->limit($limit)
                ->lockForUpdate()
                ->get();

            // mark as sending immediately (anti double-processing)
            foreach ($jobs as $job) {
                $job->update([
                    'status' => 'sending',
                ]);
            }

            return $jobs;
        });

        // 4. PROCESS EMAILS OUTSIDE TRANSACTION
        foreach ($jobs as $job) {

            try {
                $mailService->send($job->article);

                $job->update([
                    'status'  => 'sent',
                    'sent_at' => now(),
                ]);

                $job->article->update([
                    'mail_status' => 'sent',
                ]);

            } catch (\Throwable $e) {

                $job->increment('attempts');

                $job->update([
                    'status' => $job->attempts >= 5 ? 'failed' : 'pending',
                    'error'  => $e->getMessage(),
                    'available_at' => now()->addMinutes(1),
                ]);

                $job->article->update([
                    'mail_status' => $job->attempts >= 5 ? 'failed' : 'queued',
                ]);
            }
        }

        return self::SUCCESS;
    }
}