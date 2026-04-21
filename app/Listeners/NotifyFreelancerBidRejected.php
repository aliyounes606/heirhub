<?php

namespace App\Listeners;

use App\Events\BidRejected;

class NotifyFreelancerBidRejected
{
    /**
     * Handle the event.
     *
     * Future notification logic goes here (email, SMS, push, etc.).
     * Adding a new channel = adding a new listener, never modifying the service.
     */
    public function handle(BidRejected $event): void
    {
        // Extension point for future notification channels (email, SMS, push, in-app).
        // Example: $event->bid->freelancer->notify(new BidRejectedNotification($event->bid));
    }
}
