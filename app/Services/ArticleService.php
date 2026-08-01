<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Services\TicketService;
use App\Models\Ticket;
use App\Models\Article;
use App\Models\ArticleNote;
use App\Models\Attachment;
use App\Models\MailQueue;

class ArticleService
{
    /*public static function getTicketFolder(Ticket $ticket): string
    {
        return sprintf(
            '%s/%s/%s/%s',
            now()->format('Y'),
            now()->format('m'),
            now()->format('d'),
            $ticket->ticket_number
        );
    }*/
    
    public static function getBodyContent(Article $article): string
    {
        if (!$article->a_body) {
            return '';
        }

        $disk = Storage::disk('private');

        return $disk->exists($article->a_body)
            ? $disk->get($article->a_body)
            : '';
    }

    public static function getNoteContent(ArticleNote $note): string
    {
        return Storage::disk('private')->exists($note->a_note)
            ? Storage::disk('private')->get($note->a_note)
            : '';
    }

    public static function getArticleAttachments(Article $article)
    {
        return Attachment::where('article_id', $article->id)->orderBy('id')->get();
    }

    public static function getAllTicketAttachments(Ticket $ticket)
    {
        return Attachment::where('ticket_number', $ticket->ticket_number)->orderBy('id')->get();
    }

    public static function downloadAttachment(Attachment $attachment)
    {
        $disk = Storage::disk('private');

        abort_unless($disk->exists($attachment->path), 404);

        return $disk->download(
            $attachment->path,
            $attachment->original_name
        );
    }

    public static function saveBody(Ticket $ticket, string $body, bool $isHtml, ?string $messageId = null): string
    {
        $folder = TicketService::getTicketFolder($ticket) . '/body';

        $filename = $messageId
            ? md5($messageId)
            : (string) Str::uuid();

        $filename .= $isHtml ? '.html' : '.txt';

        $path = "{$folder}/{$filename}";

        Storage::disk('private')->put($path, $body);

        return $path;
    }

    public static function saveNoteBody(Ticket $ticket, Article $article, string $note): string
    {
        $folder = TicketService::getTicketFolder($ticket) .'/' . $article->id . '/note';

        $notecount = Storage::disk('private')->files($folder); //count existing notes in folder

        $filename = (count($notecount) + 1) . '.txt';

        $path = "{$folder}/{$filename}";

        Storage::disk('private')->put($path, $note);

        return $path;
    }

    public static function update(Article $article, array $data, array $files = []): void
    {
        DB::transaction(function () use ($article, $data, $files) {

            $article->update([
                'a_cc'       => implode(',', $data['a_cc'] ?? []),
                'a_bcc'      => implode(',', $data['a_bcc'] ?? []),
                'a_subject'    => $data['a_subject'],
                'status'    => $data['status'],
                'updated_by' => auth()->id(),
            ]);

            self::updateBodyContent($article, $data['a_body']);

            if (!empty($files)) {
                self::storeAttachments($article, $files);
            }

            if (!empty($data['delete_attachments'])) {
                self::deleteAttachments($data['delete_attachments']);
            }

        });

        if ($data['status'] === 'Send') {
            MailQueue::updateOrCreate(
                ['article_id' => $article->id],
                [
                    'status'       => 'Pending',
                    'attempts'     => 0,
                    'available_at' => now(),
                    'sent_at'      => null,
                    'error'        => null,
                    'created_by'   => auth()->id(),
                ]
            );
        }

        if ($data['status'] === 'Draft') {
            MailQueue::where('article_id', $article->id)->delete();
        }
        Log::info("_______________________________________");
        Log::info("Article: {$article->id} updated - Ticket: T#{$article->ticket_number}");
        Log::info("_______________________________________");
    }

    public static function updateBodyContent(Article $article, string $body): void
    {
        if (empty($article->a_body)) {
            return;
        }

        Storage::disk('private')->put($article->a_body, $body);
    }

    public static function storeAttachments(Article $article, array $files): void
    {
        $folder = TicketService::getTicketFolder($article->ticket) . '/attachments';

        foreach ($files as $file) {

            $originalName = $file->getClientOriginalName();
            $originalName = preg_replace('/[^\w\-. ]+/u', '_', $originalName);

            $extension = $file->getClientOriginalExtension();
            $storedFilename = Str::uuid() . ($extension ? ".{$extension}" : '');

            $relativePath = "{$folder}/{$storedFilename}";

            Storage::disk('private')->putFileAs(
                $folder,
                $file,
                $storedFilename
            );

            Attachment::create([
                'article_id'    => $article->id,
                'ticket_number' => $article->ticket_number,
                'filename'      => $storedFilename,
                'original_name' => $originalName,
                'path'          => $relativePath,
                'mime_type'     => $file->getMimeType(),
                'size'          => $file->getSize(),
                'content_id'    => null,
                'is_inline'     => false,
                'created_by'    => auth()->id(),
                'updated_by'    => auth()->id(),
            ]);
        }
    }

    public static function deleteAttachments(array $attachmentIds): void
    {
        $disk = Storage::disk('private');

        $attachments = Attachment::whereIn('id', $attachmentIds)->get();

        foreach ($attachments as $attachment) {

            if ($disk->exists($attachment->path)) {
                $disk->delete($attachment->path);
            }

            $attachment->delete();
        }
    }
}