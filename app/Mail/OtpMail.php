<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OtpMail extends Mailable
{
    use Queueable, SerializesModels;

    

    /**
     * Create a new message instance.
     */
    public $otp; // Variabel yang akan dipakai di view

    public function __construct($otp)
    {
        $this->otp = $otp; // Simpan OTP yang dikirim
    }

    public function build()
    {
        return $this
            ->from(config('mail.from.address'), config('mail.from.name')) // Pastikan dari alamat resmi
            ->subject('Kode OTP Anda - ' . config('app.name')) // Subjek profesional
            ->markdown('emails.otp'); // Template email
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Otp Mail',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            markdown: 'emails.otp',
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
