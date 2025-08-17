<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AccountDeletionMail extends Mailable
{
    use Queueable, SerializesModels;

    public $userName;
    public $deletionReason;
    public $deletedBy;
    public $companyName;
    public $supportEmail;

    /**
     * Create a new message instance.
     */
    public function __construct($userName, $deletionReason, $deletedBy, $companyName = 'ACME CSR Portal', $supportEmail = 'support@acme.com')
    {
        $this->userName = $userName;
        $this->deletionReason = $deletionReason;
        $this->deletedBy = $deletedBy;
        $this->companyName = $companyName;
        $this->supportEmail = $supportEmail;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Account Deletion Notification - ' . $this->companyName,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.account-deletion',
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