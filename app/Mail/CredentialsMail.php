<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class CredentialsMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public array $data;

    /**
     * Create a new message instance.
     */
    public function __construct(array $data)
    {
        $this->data = $data;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $subject = 'Vos identifiants de connexion - ' . config('app.name');
        
        if (isset($this->data['student_users']) && $this->data['student_users']->isNotEmpty()) {
            $subject .= ' (' . $this->data['student_users']->count() . ' élève(s))';
        }
        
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
            view: 'emails.credentials',
            with: [
                'inscription' => $this->data['inscription'] ?? null,
                'parent_user' => $this->data['parent_user'] ?? null,
                'student_users' => $this->data['student_users'] ?? collect(),
                'default_password' => $this->data['default_password'] ?? '123456',
                'login_url' => url('/login'),
                'contact_email' => config('app.contact_email', 'contact@schoolapp-rdc.com'),
                'contact_phone' => config('app.contact_phone', '+243 XX XXX XXXX'),
                'app_name' => config('app.name', 'SchoolApp RDC'),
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