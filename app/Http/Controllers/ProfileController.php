<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateProfileRequest;
use App\Services\ProfileService;
use Illuminate\Http\JsonResponse;

class ProfileController extends Controller
{

    public function update(UpdateProfileRequest $request, ProfileService $profileService): JsonResponse
    {
        $profileService->updateFreelancerProfile(
            $request->user(),
            $request->validated()
        );

        return response()->json([
            'success' => true,
            'message' => 'تم تحديث الملف الشخصي والمهارات بنجاح'
        ]);
    }
}
