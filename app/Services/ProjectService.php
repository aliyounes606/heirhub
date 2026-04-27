<?php
namespace App\Services;

use App\Models\Project;
use Illuminate\Support\Facades\DB;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;

class ProjectService
{
    /**
     * N+1 Problem — Before Fix:
     * Retrieving 50 projects = 1 query. Then loading client for each = 50 queries.
     * Loading tags for each = 50 queries. Total = 151 queries.
     *
     * After Fix:
     * 1 query for projects + 1 for clients + 1 for tags + 1 subquery for bids_count
     * + 1 subquery for reviews_avg_rating = ~4 queries total.
     *
     * Detected using Laravel Debugbar / DB::listen().
     *
     * Supports filters: ?min_budget=X, ?this_month=true
     */
    public function getOpenProjectsList(Request $request, int $perPage = 15): LengthAwarePaginator
    {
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

        return $query->latest()->paginate($perPage);
    }

    public function createNewProject(array $data): Project
    {
        return DB::transaction(function () use ($data) {

            $tags = $data['tags'] ?? [];
            unset($data['tags']);

            $data['client_id'] = auth()->id();

            $project = Project::create($data);

            if (!empty($tags)) {
                $project->tags()->sync($tags);
            }

            return $project;
        });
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
     * Update a project and sync tags if provided.
     * Wrapped in a transaction for atomicity — same approach as createNewProject.
     */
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