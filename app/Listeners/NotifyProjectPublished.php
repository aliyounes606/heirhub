<?php

namespace App\Listeners;

use App\Events\ProjectPublished;
use App\Jobs\SendProjectPublishedNotification;

class NotifyProjectPublished
{
    /**
     * Handle the event by dispatching the email notification job.
     *
     * The actual email sending is deferred to a queued job so the
     * API response is not blocked by mail delivery.
     */
    public function handle(ProjectPublished $event): void
    {
        SendProjectPublishedNotification::dispatch($event->project);
    }
}
