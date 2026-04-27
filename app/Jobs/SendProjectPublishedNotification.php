<?php

namespace App\Jobs;

use App\Mail\ProjectPublishedMail;
use App\Models\Project;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendProjectPublishedNotification implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;


    public int $tries = 5;


    public array $backoff = [10, 30, 60, 120, 300];

    public function __construct(public Project $project)
    {
    }


    public function handle(): void
    {
        $this->project->loadMissing('client');

        Mail::to($this->project->client->email)
            ->send(new ProjectPublishedMail($this->project));
    }
}
