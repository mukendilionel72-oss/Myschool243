<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class InscriptionMultipleMail extends Mailable
{
    use Queueable, SerializesModels;

    public $data;

    /**
     * Create a new message instance.
     */
    public function __construct($data)
    {
        $this->data = $data;
    }

    /**
     * Build the message.
     */
    public function build(): static
    {
        return $this->subject('Confirmation d\'inscription multiple - ' . $this->data['total'] . ' enfants')
            ->view('emails.inscription-multiple')
            ->with([
                'parent' => $this->data['parent'],
                'inscriptions' => $this->data['inscriptions'],
                'total' => $this->data['total'],
                'date' => $this->data['date'],
                'pdfUrl' => $this->data['pdfUrl']
            ]);
    }
}