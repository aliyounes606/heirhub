<?php

namespace App\Mail;

use App\Models\Project;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ProjectPublishedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Project $project)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'مشروعك "' . $this->project->title . '" تم نشره بنجاح',
        );
    }

    public function content(): Content
    {
        return new Content(
            htmlString: '<h2>مرحباً ' . e($this->project->client->full_name) . '</h2>'
                . '<p>تم نشر مشروعك <strong>"' . e($this->project->title) . '"</strong> بنجاح على منصة HireHub.</p>'
                . '<p>سيتمكن المستقلون الآن من تقديم عروضهم على مشروعك.</p>'
                . '<p>شكراً لاستخدامك HireHub!</p>',
        );
    }
}
