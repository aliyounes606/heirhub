<?php

namespace App\Observers;

use App\Jobs\RecalculateFreelancerRating;
use App\Models\FreelancerProfile;
use App\Models\Review;

class ReviewObserver
{
    /**
     * Handle the Review "created" event.
     *
     * When a review targets a FreelancerProfile, dispatch a background
     * job to recalculate the freelancer's cached average rating.
     */
    public function created(Review $review): void
    {
        if ($review->reviewable_type === FreelancerProfile::class) {
            RecalculateFreelancerRating::dispatch($review->reviewable_id);
        }
    }
}
