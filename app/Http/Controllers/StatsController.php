<?php

namespace App\Http\Controllers;

use App\Services\StatsService;
use Illuminate\Http\JsonResponse;

class StatsController extends Controller
{

    public function __invoke(StatsService $statsService): JsonResponse
    {
        $stats = $statsService->getPlatformOverview();

        return response()->json([
            'success' => true,
            'data' => [
                'users_count' => (int) $stats->total_users,
                'projects_count' => (int) $stats->total_projects,
                'bids_count' => (int) $stats->total_bids,
                'total_value' => number_format($stats->total_revenue_usd, 2) . ' USD',
            ]
        ]);
    }
}
