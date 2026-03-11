<?php

namespace App\Mail;

use App\Models\Document;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class DocumentSharedMail extends Mailable
{
    // use Queueable, SerializesModels;
    use SerializesModels;

    public $document;
    public $sender;
    public $token;
    public $permissions;
    public $shareMessage;
    public $isRegistered;
    public $groupeNom;

    /**
     * Create a new message instance.
     */
    public function __construct(Document $document, User $sender, $token = null, array $permissions = ['voir'], $message = null, bool $isRegistered = true, string $groupeNom = null)
    {
        $this->document = $document;
        $this->sender = $sender;
        $this->token = $token;
        $this->permissions = $permissions;
        $this->shareMessage = $message;
        $this->isRegistered = $isRegistered;
        $this->groupeNom = $groupeNom;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $subject = $this->groupeNom 
            ? "Partage de groupe [{$this->groupeNom}] : {$this->document->nom}"
            : "Partage de document : {$this->document->nom}";

        return new Envelope(
            subject: $subject,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            markdown: 'emails.documents.shared',
            with: [
                'document' => $this->document,
                'sender' => $this->sender,
                'token' => $this->token,
                'permissions' => $this->permissions,
                'shareMessage' => $this->shareMessage,
                'isRegistered' => $this->isRegistered,
                'groupeNom' => $this->groupeNom,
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
