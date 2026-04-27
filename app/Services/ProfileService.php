<?php
namespace App\Services;

use App\Models\User;
use App\Services\FreelancerProfileService;
use Illuminate\Support\Facades\DB;

class ProfileService
{

    public function updateFreelancerProfile(User $user, array $data): void
    {
        DB::transaction(function () use ($user, $data) {

            $user->profile()->updateOrCreate(
                ['user_id' => $user->id],
                [
                    'bio' => $data['bio'] ?? null,
                    'hourly_rate' => $data['hourly_rate'] ?? null,
                    'phone' => $data['phone'] ?? null,
                    'availability' => $data['availability'],
                    'portfolio_links' => $data['portfolio_links'] ?? null,
                ]
            );

            if (isset($data['skills'])) {
                $skillsSyncData = [];
                foreach ($data['skills'] as $skill) {
                    $skillsSyncData[$skill['id']] = ['years_of_experience' => $skill['years_of_experience']];
                }

                $user->skills()->sync($skillsSyncData);
            }
        });

        FreelancerProfileService::invalidateCache();
    }
}