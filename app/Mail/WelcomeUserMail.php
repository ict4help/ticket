<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\User;
use App\Models\Setting;

class WelcomeUserMail extends Mailable
{
    use Queueable, SerializesModels;

    private ?Setting $setting;    

    /**
     * Create a new message instance.
     */
    public function __construct(public User $user)
    {
        //
        $this->setting = Setting::first();
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            // subject: 'Welcome to '.config('app.name'),
            subject: 'Welcome to '. ($this->setting?->appname ?? config('app.name')),
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.welcome-user',
            with: [
                'user'    => $this->user,
                'appName' => ($this->setting?->appname ?? config('app.name')),
                'appUrl'  => rtrim($this->setting?->website ?? config('app.url'), '/'),
            ],
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
