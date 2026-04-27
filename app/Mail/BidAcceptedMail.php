<?php

namespace App\Mail;

use App\Models\Bid;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class BidAcceptedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Bid $bid)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'تم قبول عرضك على مشروع "' . $this->bid->project->title . '"',
        );
    }

    public function content(): Content
    {
        return new Content(
            htmlString: '<h2>مبروك ' . e($this->bid->freelancer->full_name) . '!</h2>'
                . '<p>تم قبول عرضك على مشروع <strong>"' . e($this->bid->project->title) . '"</strong>.</p>'
                . '<p>يمكنك الآن البدء بالعمل على المشروع.</p>'
                . '<p>بالتوفيق!</p>',
        );
    }
}
