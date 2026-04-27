<?php

namespace App\Services;

use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class ReviewService
{
    /**
     * Get paginated list of reviews with reviewer eager-loaded.
     * Supports filters: ?reviewable_type=project|freelancer, ?min_rating=X
     */
    public function getReviewsList(Request $request, int $perPage = 15): LengthAwarePaginator
    {
        $query = Review::with('reviewer:id,first_name,last_name');

        if ($request->filled('reviewable_type')) {
            $morphMap = [
                'project'    => \App\Models\Project::class,
                'freelancer' => \App\Models\FreelancerProfile::class,
            ];

            $type = $morphMap[$request->input('reviewable_type')] ?? null;

            if ($type) {
                $query->where('reviewable_type', $type);
            }
        }

        if ($request->filled('min_rating')) {
            $query->where('rating', '>=', (float) $request->input('min_rating'));
        }

        return $query->latest()->paginate($perPage);
    }

    /**
     * Get a single review with its reviewer and reviewable relations.
     * Uses lazy eager loading — similar approach to BidService::getBidDetails.
     */
    public function getReviewDetails(Review $review): Review
    {
        return $review->load([
            'reviewer:id,first_name,last_name',
            'reviewable',
        ]);
    }

    /**
     * Create a new review for a reviewable entity.
     */
    public function createReview(array $data): Review
    {
        $morphMap = [
            'project'    => \App\Models\Project::class,
            'freelancer' => \App\Models\FreelancerProfile::class,
        ];

        $review = Review::create([
            'reviewer_id'     => auth()->id(),
            'reviewable_type' => $morphMap[$data['reviewable_type']],
            'reviewable_id'   => $data['reviewable_id'],
            'rating'          => $data['rating'],
            'comment'         => $data['comment'] ?? null,
        ]);

        return $review->load('reviewer:id,first_name,last_name');
    }
}
