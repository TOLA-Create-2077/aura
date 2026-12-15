<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AuraContactMail extends Mailable
{
    use Queueable, SerializesModels;

    public $data;

    // รับទិន្នន័យពី Form ចូលមក
    public function __construct($data)
    {
        $this->data = $data;
    }

    public function build()
    {
        return $this->subject('Aura Notification - ' . ($this->data['subject'] ?? 'Reservation/Contact'))
                    ->view('emails.aura_mail'); // 
    }
}