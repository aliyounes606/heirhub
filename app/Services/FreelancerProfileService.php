<?php
namespace App\Services;

use App\Models\FreelancerProfile;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Cache;

class FreelancerProfileService
{
    /**
     * Cache TTL for the freelancers listing (5 minutes).
     *
     * Same rationale as ProjectService: meaningful DB load reduction,
     * acceptable stale-data window, with immediate invalidation on
     * relevant writes (profile update, verification).
     */
    private const CACHE_TTL_SECONDS = 300;

    /**
     * Cache version key — incrementing this invalidates all
     * freelancer listing cache entries.
     */
    private const CACHE_VERSION_KEY = 'freelancers:version';

    public function getFreelancersList(Request $request): LengthAwarePaginator
    {
        $cacheKey = $this->buildCacheKey($request);

        return Cache::remember($cacheKey, self::CACHE_TTL_SECONDS, function () use ($request) {
            $query = User::activeFreelancers()
                ->with([
                    'profile' => function ($query) {
                        $query->select('id', 'user_id', 'hourly_rate', 'availability', 'avatar_url');
                    },
                    'skills:id,name'
                ])
                ->withAvg('profileReviews', 'rating');

            if ($request->boolean('available')) {
                $query->whereHas('profile', fn($q) => $q->available());
            }

            if ($request->input('sort') === 'top_rated') {
                $query->orderByDesc('profile_reviews_avg_rating');
            } else {
                $query->orderByDesc('profile_reviews_avg_rating');
            }

            return $query->paginate(15);
        });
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

        self::invalidateCache();

        return ['status' => 200, 'message' => 'تم التحقق من المستقل بنجاح.'];
    }

    /**
     * Build a deterministic cache key that accounts for filters, sorting, and pagination.
     */
    private function buildCacheKey(Request $request): string
    {
        $version = Cache::get(self::CACHE_VERSION_KEY, 1);
        $page = $request->input('page', 1);
        $available = $request->boolean('available') ? '1' : '0';
        $sort = $request->input('sort', 'default');

        return "freelancers:v{$version}:page={$page}:available={$available}:sort={$sort}";
    }

    /**
     * Invalidate all freelancer listing cache entries by incrementing
     * the version counter. Used by this service and ProfileService.
     */
    public static function invalidateCache(): void
    {
        Cache::increment(self::CACHE_VERSION_KEY);
    }
}