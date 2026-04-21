<?php
namespace App\Services;

use Illuminate\Support\Facades\DB;

class StatsService
{

    public function getPlatformOverview(): object
    {
        return DB::table('users')
            ->selectRaw('
                (SELECT COUNT(*) FROM users) as total_users,
                (SELECT COUNT(*) FROM projects) as total_projects,
                (SELECT COUNT(*) FROM bids) as total_bids,
                (SELECT SUM(amount) / 100 FROM bids) as total_revenue_usd
            ')
            ->first();
    }
}