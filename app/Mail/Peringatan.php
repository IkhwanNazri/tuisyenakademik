<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/** Email peringatan kelas dan yuran. Rupa: resources/views/emails/peringatan.blade.php */
class Peringatan extends Mailable
{
    /**
     * @param  array  $isi  tajuk, sapaan, besar, baris[], nota, butang, pautan
     * @param  string|null  $banner  JPEG, dimasukkan terus dalam email
     */
    public function __construct(public array $isi, public ?string $banner = null) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: $this->isi['tajuk']);
    }

    public function content(): Content
    {
        return new Content(view: 'emails.peringatan');
    }
}
