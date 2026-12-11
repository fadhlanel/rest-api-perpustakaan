<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PasswordResetMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $nama;

    public string $resetUrl;

    public int $expiryMinutes;

    public function __construct(string $nama, string $resetUrl, int $expiryMinutes = 60)
    {
        $this->nama = $nama;
        $this->resetUrl = $resetUrl;
        $this->expiryMinutes = $expiryMinutes;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Reset Password Akun PustakaDigital',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.password-reset',
            with: [
                'nama' => $this->nama,
                'resetUrl' => $this->resetUrl,
                'expiryMinutes' => $this->expiryMinutes,
            ],
        );
    }
}
