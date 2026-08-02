<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Webklex\PHPIMAP\ClientManager;
use Illuminate\Support\Str;
use App\Services\TicketService;
use App\Helpers\AppSettingHelper;
use App\Models\Ticket;
use App\Models\Article;
use App\Models\Attachment;
use App\Models\Customer;

class ImapService
{
    public function testConnection(): array
    {
        try {

            $this->connect();

            return [
                'success' => true,
                'message' => 'IMAP connection successful.',
                'folders' => $this->getFoldersPath(),
            ];

        } catch (\Throwable $e) {

            return [
                'success' => false,
                // 'message' => 'IMAP connection failed. Check the credentials. ' . $e->getMessage(),
                'message' => 'IMAP connection failed. Please check your IMAP configuration and credentials.',
                'folders' => [],
            ];

        }
    }

    private function connect()
    {
        try {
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

            return $client;

        } catch (\Throwable $e) {
             Log::warning('IMAP connection failed: '. $e->getMessage());
            return $e;
        }
    }

    private function flattenFolders($folders, array &$list = []): void
    {
        foreach ($folders as $folder) {

            $list[] = $folder->path;

            if ($folder->hasChildren()) {
                $this->flattenFolders($folder->children, $list);
            }
        }
    }

    /*public function getFoldersPath(): array
    {
        $client = $this->connect();

        if (!$client) {
            return [];
        }

        $imapFolders = $client->getFolders();

        $folders = [];

        foreach ($imapFolders as $folder) {

            $folders[] = [
                'name'      => $folder->name,
                'path'      => $folder->path,
                'delimiter' => $folder->delimiter,
            ];

        }

        return $folders;
    }*/

    public function getFoldersPath(): array
    {
        $client = $this->connect();

        if (!$client) {
            return [];
        }

        $imapFolders = $client->getFolders();

        // dd($imapFolders->first());

        $folders = [];

        $this->flattenFolders($imapFolders, $folders);

        sort($folders, SORT_NATURAL | SORT_FLAG_CASE);

        return $folders;
    }

    public function fetch(): void
    {
        // We make a Benchmark in Logs to follow the email IMAP servers timeout
        $start = microtime(true);

        $client = $this->connect();

        $appSettingHelper = AppSettingHelper::get();

        // Log::info('Before getFolder');

        $folderName = $appSettingHelper?->email_fetch_folder ?? 'INBOX';
        $folder = $client->getFolder($folderName);

        // Log::info('After getFolder');

        // Log::info('Before get messages');

        $messages = $folder->messages()->all()->limit($appSettingHelper->email_fetch_limit)->get();

        // Log::info('After get messages');

        foreach ($messages as $message) {

            // If one email is corrupted, the others are still processed.
            try {

                $this->processMessage($message);

                // Mark as read
                // $message->setFlag('Seen');

                // Optional move to a folder
                // $message->move('Processed');
                // $message->move('INBOX.Processed');

                //Mark as read and/or move to a folder in emailbox
                if ($appSettingHelper?->email_mark_seen === 'Enabled') {
                    $message->setFlag('Seen');
                    Log::info("Email Marked: Seen");
                }

                if (
                    $appSettingHelper?->email_move_processed === 'Enabled' &&
                    !empty($appSettingHelper?->email_processed_folder)
                ) {
                    $message->move($appSettingHelper?->email_processed_folder);
                    Log::info("Email: Moved");
                    Log::info("_______________________________");
                }

            } catch (\Throwable $e) {

                Log::error($e);

            }
        }
        Log::info('Fetch finished in ' . round(microtime(true) - $start, 2) . ' sec');
        Log::info("_______________________________");
    }

    private function addressList($attribute): string
    {
        return collect($attribute->toArray())
            ->map(fn($address) => $address->mail ?? '')
            ->filter()
            ->implode(',');
    }

    // Exclude <> from message_id if exist
    private function normalizeMessageId(?string $id): string
    {
        return trim((string) $id, " <>\t\r\n");
    }

    private function processMessage($message): void
    {
        //We check if an error occurs with attachments, we are not left with a created ticket and no article.
        DB::transaction(function () use ($message) {

            $messageId = (string) $message->getMessageId();

            Log::info('======================');
            Log::info('Message-ID: ' . $messageId);
            Log::info('In-Reply-To: ' . (string) $message->getInReplyTo());
            Log::info('References: ' . (string) $message->getReferences());

            if (Article::where('message_id', $messageId)->exists()) {
                dump("Skipped: {$messageId}");
                // return;

                Log::info("_______________________________");
                Log::info("Skipped: {$messageId}");
                return false;
            }

            $subject = (string) $message->getSubject();

            // $ticket = $this->findTicket($subject);
            $ticket = null;

            // 1. After In-Reply-To
            $inReplyTo = trim((string) $message->getInReplyTo());

            Log::info('Checking InReplyTo');

            if (!empty($inReplyTo)) {
                $ticket = $this->findTicketByMessageId($inReplyTo);

                Log::info($ticket ? 'Ticket found by InReplyTo' : 'Ticket NOT found by InReplyTo');
            }            

            // 2. References (Some email programs (Outlook, Apple Mail, sometimes Thunderbird) not only use In-Reply-To, but also fill in References.)
            if (!$ticket) {

                Log::info('Checking References');

                $references = trim((string) $message->getReferences());

                if ($references) {
                    $ticket = $this->findTicketByReferences($references);

                    Log::info($ticket
                        ? 'Ticket found by References'
                        : 'Ticket NOT found by References');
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
                Log::info("_______________________________");
                Log::info("Created ticket {$ticket->ticket_number}");

            } else {
                // dump("Found ticket: {$ticket->ticket_number}");
                Log::info("Found ticket {$ticket->ticket_number}");
            }

            // $bodyPath = $this->saveBody($ticket, $message);
            $html = $message->getHTMLBody();
            $text = $message->getTextBody();

            $isHtml = !empty(trim($html));

            $bodyPath = TicketService::saveBody(
                $ticket,
                $isHtml ? $html : $text,
                $isHtml,
                $messageId
            );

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

            $this->saveAttachments(
                $article,
                $ticket,
                $message
            );

            $this->createCustomer(
                $message
            );

            dump("Article {$article->id} created");            
            Log::info("Article {$article->id} created");
            // Log::info("_______________________________");

        });        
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
        $messageId = $this->normalizeMessageId($messageId);

        $article = Article::where('message_id', $messageId)->first();

        return $article?->ticket;
    }

    private function findTicketByReferences(string $references): ?Ticket
    {
        if (empty($references)) {
            Log::info('References is empty');
            return null;
        }

        Log::info('Searching References: ' . $references);

        $references = str_replace(['<', '>'], '', $references);

        $ids = preg_split('/[\s,]+/', $references);

        foreach ($ids as $messageId) {

            $messageId = trim($messageId);

            if ($messageId === '') {
                continue;
            }

            $article = Article::where('message_id', $messageId)->first();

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
            'ticket_number' => TicketService::generateTicketNumber(),
            'status'        => 'New',
            'priority'        => 'Low',
            'title'         => (string) $message->getSubject(),
            'customer'      => $from?->mail,
            'owner'         => 2,
            'created_by'    => 2,
            'updated_by'    => 2,
        ]);
    }

    private function createArticle(Ticket $ticket, $message, string $bodyPath): Article
    {
        return Article::create([
            'ticket_id'      => $ticket->id,
            'ticket_number'  => $ticket->ticket_number,

            'status'  => 'Received',

            'a_from'     => $message->getFrom()->first()?->mail,
            'a_to'       => $this->addressList($message->getTo()),
            'a_cc'       => $this->addressList($message->getCc()),
            'a_bcc'      => $this->addressList($message->getBcc()),

            'a_subject'        => (string) $message->getSubject(),
            'a_body'           => $bodyPath,

            'direction'      => 'Incoming',
            'is_html'        => !empty(trim($message->getHTMLBody())),

            'message_id'     => (string) $message->getMessageId(),
            'in_reply_to'    => (string) $message->getInReplyTo(),
            'references'     => (string) $message->getReferences(),
            'mail_date'      => $message->getDate(),

            'created_by'     => 2,
            'updated_by'     => 2,
        ]);
    }

    private function saveAttachments(Article $article, Ticket $ticket, $message): void
    {
        if ($message->getAttachments()->count() === 0) {
            return;
        }

        $folder = TicketService::getTicketFolder($ticket) . '/attachments/' .$article->id;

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
                'ticket_number' => $ticket->id,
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

    private function createCustomer($message): Customer
    {
        $from = $message->getFrom()->first();

        //We get the name from email sender if has one in front of the email
        $name = $from?->personal;
        
        //If does not have a name, then we extract it from email address
        if (empty($name)) {
            $username = explode('@', $from?->mail)[0];
            $name = ucwords(str_replace(['.', '_', '-'], ' ', strtolower($username)));
        }

        // firstOrCreate checks if there is already a row that matches the conditions in the first array since email must be unique
        return Customer::firstOrCreate(
            [
                'email' => $from?->mail,
            ],
            [
                'name'       => $name,
                'company_id' => 0,
                'created_by' => 2,
                'updated_by' => 2,
            ]
        );
    }
}