<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Services\QueueService;
use App\Models\MailQueue;

class ProcessEmailQueue extends Command
{
    protected $signature = 'mail:process-queue';

    protected $description = 'Process mail queue with rate limiting';

    public function handle(QueueService $queueService): int
    {
        // 1. RATE LIMIT CHECK (global 60/min)
        $sentInLastMinute = MailQueue::where('status', 'Sent')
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

            $jobs = MailQueue::where('status', 'Pending')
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
        }

        return self::SUCCESS;
    }
}