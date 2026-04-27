<?php

namespace App\Mail;

use App\Models\Bid;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class BidRejectedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Bid $bid)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'تحديث بخصوص عرضك على مشروع "' . $this->bid->project->title . '"',
        );
    }

    public function content(): Content
    {
        return new Content(
            htmlString: '<h2>مرحباً ' . e($this->bid->freelancer->full_name) . '</h2>'
                . '<p>نأسف لإبلاغك بأن عرضك على مشروع <strong>"' . e($this->bid->project->title) . '"</strong> لم يُقبل.</p>'
                . '<p>لا تقلق، هناك العديد من المشاريع الأخرى التي يمكنك التقديم عليها.</p>'
                . '<p>نتمنى لك التوفيق في المشاريع القادمة!</p>',
        );
    }
}
