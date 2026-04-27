<?php

namespace App\Listeners;

use App\Events\BidAccepted;
use App\Jobs\SendBidAcceptedNotification;

class NotifyFreelancerBidAccepted
{
    /**
     * Handle the event by dispatching the email notification job.
     *
     * The actual email sending is deferred to a queued job so the
     * API response is not blocked by mail delivery.
     */
    public function handle(BidAccepted $event): void
    {
        SendBidAcceptedNotification::dispatch($event->bid);
    }
}
