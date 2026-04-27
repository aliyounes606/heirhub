<?php

namespace App\Listeners;

use App\Events\BidRejected;
use App\Jobs\SendBidRejectedNotification;

class NotifyFreelancerBidRejected
{
    /**
     * Handle the event by dispatching the email notification job.
     *
     * The actual email sending is deferred to a queued job so the
     * API response is not blocked by mail delivery.
     */
    public function handle(BidRejected $event): void
    {
        SendBidRejectedNotification::dispatch($event->bid);
    }
}
