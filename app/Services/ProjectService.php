<?php
namespace App\Services;

use App\Models\Project;
use App\Events\ProjectPublished;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;

class ProjectService
{
    /**
     * Cache TTL for the open projects listing (5 minutes).
     *
     * Why 5 minutes:
     * - Meaningful DB load reduction on a high-traffic listing endpoint.
     * - Stale-data window is acceptable for a marketplace listing.
     * - Immediate invalidation on writes (project creation, bid acceptance)
     *   eliminates the most important stale-data scenarios.
     */
    private const CACHE_TTL_SECONDS = 300;

    /**
     * Cache version key — incrementing this invalidates all
     * open-projects cache entries without needing to enumerate
     * every possible filter/page combination.
     */
    private const CACHE_VERSION_KEY = 'open_projects:version';




    public function getOpenProjectsList(Request $request, int $perPage = 15): LengthAwarePaginator
    {
        $cacheKey = $this->buildCacheKey($request, $perPage);

        return Cache::remember($cacheKey, self::CACHE_TTL_SECONDS, function () use ($request, $perPage) {
            $query = Project::open()
                ->with([
                    'client:id,first_name,last_name',
                    'tags:id,name'
                ])
                ->withCount('bids')
                ->withAvg('reviews', 'rating');

            if ($request->filled('min_budget')) {
                $query->minBudget((int) $request->input('min_budget'));
            }
            if ($request->boolean('this_month')) {
                $query->publishedThisMonth();
            }

            if ($request->boolean('this_month')) {
                $query->publishedThisMonth();
            }

            return $query->latest()->paginate($perPage);
        });
    }

    public function createNewProject(array $data): Project
    {
        $project = DB::transaction(function () use ($data) {

            $tags = $data['tags'] ?? [];
            unset($data['tags']);

            $data['client_id'] = auth()->id();

            $project = Project::create($data);

            if (!empty($tags)) {
                $project->tags()->sync($tags);
            }

            return $project;
        });

        self::invalidateCache();

        event(new ProjectPublished($project));

        return $project;
    }


    public function getProjectDetails(Project $project): Project
    {
        return $project->load([
            'client:id,first_name,last_name',
            'tags:id,name',
            'attachments',
            'bids.freelancer:id,first_name,last_name',
            'reviews.reviewer:id,first_name,last_name'
        ]);
    }

    /**
     * Build a deterministic cache key that accounts for filters, sorting, and pagination.
     * Includes a version number so all entries can be invalidated at once.
     */
    private function buildCacheKey(Request $request, int $perPage): string
    {
        $version = Cache::get(self::CACHE_VERSION_KEY, 1);
        $page = $request->input('page', 1);
        $minBudget = $request->input('min_budget', '');
        $thisMonth = $request->boolean('this_month') ? '1' : '0';

        return "open_projects:v{$version}:page={$page}:per_page={$perPage}:min_budget={$minBudget}:this_month={$thisMonth}";
    }

    /**
     * Invalidate all open-projects cache entries by incrementing
     * the version counter. Old cache keys will naturally miss.
     */
    public static function invalidateCache(): void
    {
        Cache::increment(self::CACHE_VERSION_KEY);
    }

    public function updateProject(Project $project, array $data): Project
    {
        return DB::transaction(function () use ($project, $data) {

            $tags = $data['tags'] ?? null;
            unset($data['tags']);

            $project->update($data);

            if (!is_null($tags)) {
                $project->tags()->sync($tags);
            }

            return $project;
        });
    }

    /**
     * Delete a project and all related data (bids, attachments, reviews cascade via FK).
     */
    public function deleteProject(Project $project): void
    {
        $project->delete();
    }
}