<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\Intern;
use App\Models\User;

class InternWelcomeMail extends Mailable
{
    use Queueable, SerializesModels;

    public Intern $intern;
    public User $user;
    public string $password;

    /**
     * Create a new message instance.
     */
    public function __construct(Intern $intern, User $user, string $password)
    {
        $this->intern = $intern;
        $this->user = $user;
        $this->password = $password;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Selamat Bergabung di Dagang Creative Intern Program!',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            markdown: 'emails.intern-welcome',
            with: [
                'intern' => $this->intern,
                'user' => $this->user,
                'password' => $this->password,
                'loginUrl' => url('/login'),
            ],
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
