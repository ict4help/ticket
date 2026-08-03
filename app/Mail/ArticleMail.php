<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Mailables\Headers;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Support\Facades\Storage;
use App\Models\Article;

class ArticleMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public function __construct(public Article $article)
    {
        //
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            // subject: 'Article Mail',
            subject: $this->article->a_subject,
            replyTo: $this->addresses($this->article->a_from),
            to: $this->addresses($this->article->a_to),
            cc: $this->addresses($this->article->a_cc),
            bcc: $this->addresses($this->article->a_bcc),
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        $body = Storage::disk('private')->get($this->article->a_body);

        // Attach Agent signature
        if ($this->article->direction === 'Outgoing') {

            $body .= view('emails.agentsignature', ['user' => $this->article->createdBy,])->render();
        }

        return new Content('emails.articlebody', with: ['body' => $body,],);
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, Attachment>
     */
    public function attachments(): array
    {
        // return [];
        $attachments = [];

        foreach ($this->article->attachments as $attachment) {

            $attachments[] = Attachment::fromStorageDisk(
                'private',
                $attachment->path
            )->as($attachment->original_name)
             ->withMime($attachment->mime_type);
        }

        return $attachments;
    }

    public function headers(): Headers
    {
        $text = [];

        if (!empty($this->article->in_reply_to)) {
            $text['In-Reply-To'] = $this->article->in_reply_to;
        }

        return new Headers(
            messageId: $this->article->message_id,
            references: !empty($this->article->references)
                ? explode(' ', $this->article->references)
                : [],
            text: $text,
        );
    }

    protected function addresses(?string $emails): array
    {
        if (blank($emails)) {
            return [];
        }

        return collect(explode(',', $emails))
            ->map(fn ($email) => new Address(trim($email)))
            ->all();
    }
}
