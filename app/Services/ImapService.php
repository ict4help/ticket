<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Webklex\PHPIMAP\ClientManager;
use Illuminate\Support\Str;
use App\Models\Ticket;
use App\Models\Article;
use App\Models\Attachment;

class ImapService
{
    public function fetch(): void
    {
        $client = (new ClientManager())->make([
            'host'          => env('IMAP_HOST'),
            'port'          => env('IMAP_PORT'),
            'encryption'    => env('IMAP_ENCRYPTION'),
            'validate_cert' => env('IMAP_VALIDATE_CERT'),
            'username'      => env('IMAP_USERNAME'),
            'password'      => env('IMAP_PASSWORD'),
            'protocol'      => 'imap',
        ]);

        $client->connect();

        $folder = $client->getFolder('INBOX');

        $messages = $folder->messages()->all()->limit(10)->get();

        foreach ($messages as $message) {
            $this->processMessage($message);
        }
    }

    private function addressList($attribute): string
    {
        return collect($attribute->toArray())
            ->map(fn($address) => $address->mail ?? '')
            ->filter()
            ->implode(',');
    }

    private function processMessage($message): void
    {
        //We check if an error occurs with attachments, we are not left with a created ticket and no article.
        DB::transaction(function () use ($message) {

            $messageId = (string) $message->getMessageId();

            if (Article::where('message_id', $messageId)->exists()) {
                dump("Skipped: {$messageId}");
                return;
            }

            $subject = (string) $message->getSubject();

            // $ticket = $this->findTicket($subject);
            $ticket = null;

            // 1. After In-Reply-To
            $inReplyTo = trim((string) $message->getInReplyTo());

            if (!empty($inReplyTo)) {
                $ticket = $this->findTicketByMessageId($inReplyTo);
            }

            // 2. References (Some email programs (Outlook, Apple Mail, sometimes Thunderbird) not only use In-Reply-To, but also fill in References.)
            if (!$ticket) {
                $references = trim((string) $message->getReferences());

                if ($references) {
                    $ticket = $this->findTicketByReferences($references);
                }
            }

            // 3. After [TKT-123456]
            if (!$ticket) {
                $ticket = $this->findTicket((string) $message->getSubject());
            }

            // 4. If no exist, create a new one
            if (!$ticket) {
                $ticket = $this->createTicket($message);

                // dump("Created ticket: {$ticket->ticket_number}");
                Log::info("Created ticket {$ticket->ticket_number}");

            } else {
                // dump("Found ticket: {$ticket->ticket_number}");
                Log::info("Found ticket {$ticket->ticket_number}");
            }

            $bodyPath = $this->saveBody($ticket, $message);

            $data = [
                'ticket_id'      => $ticket->id,
                'ticket_number'  => $ticket->ticket_number,
                'subject'        => $subject,
                'from'           => $message->getFrom()->first()?->mail,
                'to'             => collect($message->getTo())->pluck('mail')->implode(','),
                'cc'             => collect($message->getCc())->pluck('mail')->implode(','),
                'bcc'            => collect($message->getBcc())->pluck('mail')->implode(','),
                'body'           => $bodyPath,
                'is_html'        => !empty(trim($message->getHTMLBody())),
                'message_id'     => $messageId,
                'in_reply_to'    => (string) $message->getInReplyTo(),
                'references'     => (string) $message->getReferences(),
                'attachments'    => $message->getAttachments()->count(),
            ];

            $article = $this->createArticle(
                $ticket,
                $message,
                $bodyPath
            );

            $this->updateTicketStats(
                $ticket,
                $article,
                $message->getAttachments()->count()
            );

            $this->saveAttachments(
                $article,
                $ticket,
                $message
            );

            dump("Article {$article->id} created");

        });

        //Mark email as read
        $message->setFlag('Seen');
        $message->setFlag('Flagged');
    }

    private function findTicket(string $subject): ?Ticket
    {
        if (!preg_match('/\[TKT-(\d+)\]/i', $subject, $matches)) {
            return null;
        }

        return Ticket::where('ticket_number', $matches[1])->first();
    }

    private function findTicketByMessageId(string $messageId): ?Ticket
    {
        if (empty($messageId)) {
            return null;
        }

        $article = Article::where('message_id', trim($messageId))->first();

        return $article?->ticket;
    }

    private function findTicketByReferences(string $references): ?Ticket
    {
        if (empty($references)) {
            return null;
        }

        // References poate conține mai multe Message-ID-uri
        preg_match_all('/<[^>]+>/', $references, $matches);

        foreach ($matches[0] as $messageId) {
            $article = Article::where('message_id', trim($messageId))->first();

            if ($article) {
                return $article->ticket;
            }
        }

        return null;
    }

    private function createTicket($message): Ticket
    {
        $from = $message->getFrom()->first();

        return Ticket::create([
            'ticket_number' => $this->generateTicketNumber(),
            'status'        => 'New',
            'priority'        => 'Low',
            'title'         => (string) $message->getSubject(),
            'customer'      => $from?->mail,
            'owner'         => 2,
            'last_article_id'        => null,
            'last_reply_at'          => $message->getDate(),
            'last_customer_reply_at' => $message->getDate(),
            'last_agent_reply_at'    => null,
            'created_by'    => 2,
            'updated_by'    => 2,
        ]);
    }

    private function generateTicketNumber(): int
    {
        $last = Ticket::orderByDesc('ticket_number')->first();

        return $last
            ? ((int) $last->ticket_number + 1)
            : 100000;
    }

    private function getTicketFolder(Ticket $ticket): string
    {
        return sprintf(
            '%s/%s/%s/%s',
            now()->format('Y'),
            now()->format('m'),
            now()->format('d'),
            $ticket->ticket_number
        );
    }

    private function saveBody(Ticket $ticket, $message): string
    {
        $folder = $this->getTicketFolder($ticket) . '/body';        

        $html = $message->getHTMLBody();
        $text = $message->getTextBody();

        $messageId = (string) $message->getMessageId();

        $isHtml = !empty(trim($html));

        $filename = md5($messageId) . ($isHtml ? '.html' : '.txt');

        Storage::disk('private')->put(
            "{$folder}/{$filename}",
            $isHtml ? $html : $text
        );

        return "{$folder}/{$filename}";
    }

    private function createArticle(Ticket $ticket, $message, string $bodyPath): Article
    {
        return Article::create([
            'ticket_id'      => $ticket->id,
            'ticket_number'  => $ticket->ticket_number,

            'a_from'     => $message->getFrom()->first()?->mail,
            'a_to'       => $this->addressList($message->getTo()),
            'a_cc'       => $this->addressList($message->getCc()),
            'a_bcc'      => $this->addressList($message->getBcc()),

            'a_subject'        => (string) $message->getSubject(),
            'a_body'           => $bodyPath,

            'direction'      => 'incoming',
            'is_html'        => !empty(trim($message->getHTMLBody())),

            'message_id'     => (string) $message->getMessageId(),
            'in_reply_to'    => (string) $message->getInReplyTo(),
            'references'     => (string) $message->getReferences(),
            'mail_date'      => $message->getDate(),

            'mail_status'    => null,
            'sent_at'        => null,
            'error_message'  => null,

            'created_by'     => 2,
            'updated_by'     => 2,
        ]);
    }

    private function updateTicketStats(Ticket $ticket, Article $article, int $attachmentCount = 0): void
    {
        $ticket->last_article_id = $article->id;
        $ticket->last_reply_at = $article->mail_date ?? now();

        if ($article->direction === 'incoming') {
            $ticket->last_customer_reply_at = $article->mail_date ?? now();
        }

        if ($article->direction === 'outgoing') {
            $ticket->last_agent_reply_at = $article->mail_date ?? now();
        }

        $ticket->article_count++;

        if ($attachmentCount > 0) {
            $ticket->attachment_count += $attachmentCount;
        }

        $ticket->save();
    }

    private function saveAttachments(Article $article, Ticket $ticket, $message): void
    {
        if ($message->getAttachments()->count() === 0) {
            return;
        }

        $folder = $this->getTicketFolder($ticket) . '/attachments';

        foreach ($message->getAttachments() as $attachment) {

            // Avoid the same name of the file
            $originalName = $attachment->filename ?: $attachment->name;
            $originalName = preg_replace('/[^\w\-. ]+/u', '_', $originalName);

            $extension = pathinfo($originalName, PATHINFO_EXTENSION);

            $storedFilename = Str::uuid() . ($extension ? ".{$extension}" : '');

            $relativePath = "{$folder}/{$storedFilename}";

            Storage::disk('private')->put($relativePath, $attachment->content);

            Attachment::create([
                'article_id'    => $article->id,
                'ticket_number'    => $ticket->id,
                'filename'      => $storedFilename,
                'original_name' => $originalName,
                'path'          => $relativePath,
                'mime_type'     => $attachment->getMimeType(),
                'size'          => $attachment->size,
                'content_id'    => $attachment->content_id?->first(),
                'is_inline'     => $attachment->disposition === 'inline',
                'created_by'    => 2,
                'updated_by'    => 2,
            ]);
        }
    }
}