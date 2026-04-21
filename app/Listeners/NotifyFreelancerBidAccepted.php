<?php

namespace App\Listeners;

use App\Events\BidAccepted;

class NotifyFreelancerBidAccepted
{
    /**
     * Handle the event.
     *
     * Future notification logic goes here (email, SMS, push, etc.).
     * Adding a new channel = adding a new listener, never modifying the service.
     */
    public function handle(BidAccepted $event): void
    {
        // Extension point for future notification channels (email, SMS, push, in-app).
        // Example: $event->bid->freelancer->notify(new BidAcceptedNotification($event->bid));
    }
}
