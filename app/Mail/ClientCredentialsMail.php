<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/**
 * Müştəriyə layihə giriş məlumatı. Növbəyə (queue) QOYULMUR — parol
 * serializasiya olunub jobs cədvəlinə düşməsin deyə yalnız sinxron göndərilir.
 */
class ClientCredentialsMail extends Mailable
{
    use Queueable;

    public function __construct(
        public string $projectName,
        public string $loginUrl,
        public string $username,
        public string $password,
        public ?string $recipientName = null,
        public ?string $note = null,
    ) {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            from: new Address((string) config('mail.from.address'), 'RS Code'),
            replyTo: [new Address('info@rs-code.az', 'RS Code')],
            subject: $this->projectName . ' — giriş məlumatlarınız',
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.client-credentials');
    }
}
