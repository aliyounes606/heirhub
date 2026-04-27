<?php

namespace App\Jobs;

use App\Models\FreelancerProfile;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Cache;

/**
 * Recalculates a freelancer's average rating from fresh DB data
 * and stores the result in cache.
 *
 * Uses ShouldBeUnique keyed by profile ID to prevent duplicate
 * recalculations when multiple reviews arrive simultaneously.
 * The job always reads fresh data at execution time, so even if
 * a second review arrives while the job is queued, the computed
 * average will be correct.
 */
class RecalculateFreelancerRating implements ShouldQueue, ShouldBeUnique
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;


    public int $tries = 3;


    public array $backoff = [5, 15, 30];

    public function __construct(public int $freelancerProfileId)
    {
    }


    public function uniqueId(): string
    {
        return (string) $this->freelancerProfileId;
    }


    public function handle(): void
    {
        $profile = FreelancerProfile::find($this->freelancerProfileId);

        if (!$profile) {
            return;
        }

        $averageRating = $profile->reviews()->avg('rating');

        Cache::put(
            "freelancer_rating:{$this->freelancerProfileId}",
            $averageRating,
            now()->addHours(24)
        );
    }
}
