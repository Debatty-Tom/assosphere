<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SendInvitation extends Mailable
{
    use Queueable, SerializesModels;

    public string $path;

    protected User $user;
    protected $token;

    /**
     * Create a new message instance.
     */
    public function __construct(User $user, $token)
    {
        $this->user = $user;
        $this->token = $token;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Assosphere - Nouvel utilisateur',
            from: new Address(
                env('MAIL_FROM_ADDRESS', 'webdev@tomdebatty.com'),
                env('MAIL_FROM_NAME', 'Assosphere')
            ),
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            markdown: 'components.mail.invitation',
            with: [
                'organization' => $this->user->currentOrganization,
                'token' => $this->token,
                'email' => $this->user->email,
            ],
        );
    }
}
