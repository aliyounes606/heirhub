<?php
namespace App\Services;

use App\Models\FreelancerProfile;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class FreelancerProfileService
{
    public function getFreelancersList(Request $request): LengthAwarePaginator
    {
        $query = User::activeFreelancers()
            ->with([
                'profile' => function ($query) {
                    $query->select('id', 'user_id', 'hourly_rate', 'availability', 'avatar_url');
                },
                'skills:id,name'
            ])
            ->withAvg('profileReviews', 'rating');

        // Filter: only freelancers whose availability = 'available'
        if ($request->boolean('available')) {
            $query->whereHas('profile', fn($q) => $q->available());
        }

        // Sort: by highest average rating (default: by rating descending)
        if ($request->input('sort') === 'top_rated') {
            $query->orderByDesc('profile_reviews_avg_rating');
        } else {
            $query->orderByDesc('profile_reviews_avg_rating');
        }

        return $query->paginate(15);
    }

    public function getProfileWithRelations(FreelancerProfile $profile): FreelancerProfile
    {
        $profile->load([
            'user:id,first_name,last_name,email',

            'user.skills' => fn($query) => $query->select('skills.id', 'skills.name'),

            'reviews.reviewer:id,first_name,last_name'
        ]);

        if ($profile->user) {
            $profile->user->loadCount('projects');
        }

        return $profile;
    }

    public function verifyFreelancer(User $user): array
    {
        if ($user->role !== \App\Enums\UserRole::Freelancer) {
            return ['status' => 403, 'message' => 'يمكن التحقق من حسابات المستقلين فقط.'];
        }

        if ($user->is_verified) {
            return ['status' => 400, 'message' => 'تم التحقق من المستقل مسبقًا.'];
        }

        $user->forceFill(['is_verified' => true])->save();

        return ['status' => 200, 'message' => 'تم التحقق من المستقل بنجاح.'];
    }
}