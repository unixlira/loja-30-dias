<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class WelcomeMail extends Mailable
{
    use Queueable, SerializesModels;

    // O cliente novo chega pelo construtor e fica disponível na view
    public function __construct(public User $user)
    {
    }

    // Envelope: o assunto do e-mail
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Bem-vindo à FerraKora!',
        );
    }

    // Conteúdo: uma view Blade, como uma página
    public function content(): Content
    {
        return new Content(
            view: 'emails.welcome',
        );
    }
}
