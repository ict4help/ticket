<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use App\Models\Ticket;
use App\Models\Article;
use App\Models\Attachment;

class TicketService
{
    /*public static function generateTicketNumber(): int
    {
        $last = Ticket::orderByDesc('ticket_number')->first();

        return $last
            ? ((int) $last->ticket_number + 1)
            : 100000;
    }*/

    // We use this method because avoids race conditions and prevents duplicate ticket numbers
    // caused by concurrent requests or form resubmissions.
    public static function assignTicketNumber(Ticket $ticket): void
    {
        $ticket->update([
            'ticket_number' => 100000 + $ticket->id,
        ]);
    }

    public static function getTicketFolder(Ticket $ticket): string
    {
        return sprintf(
            '%s/%s/%s/%s/%s',            
            now()->format('Y'),
            now()->format('m'),
            now()->format('d'),
            'ticket',
            $ticket->ticket_number,            
        );
    }

    public static function saveBody(Ticket $ticket, string $body, ?string $messageId = null): string
    {
        $folder = self::getTicketFolder($ticket) . '/body';

        $filename = $messageId
            ? md5($messageId)
            : (string) Str::uuid();

        $filename .= '.html';

        $path = "{$folder}/{$filename}";

        Storage::disk('private')->put($path, $body);

        return $path;
    }

    public static function saveAttachments(Ticket $ticket, Article $article, array $files): void
    {
        if (empty($files)) {
            return;
        }

        $folder = self::getTicketFolder($ticket) . '/attachments';

        foreach ($files as $file) {

            if (!$file->isValid()) {
                continue;
            }

            $originalName = preg_replace(
                '/[^\w\-. ]+/u',
                '_',
                $file->getClientOriginalName()
            );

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
                'ticket_number' => $ticket->ticket_number,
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
}