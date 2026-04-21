<?php

namespace App\Http\Controllers;

use App\Models\FreelancerProfile;
use App\Services\FreelancerProfileService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FreelancerController extends Controller
{

    public function index(Request $request, FreelancerProfileService $profileService)
    {
        $freelancers = $profileService->getFreelancersList($request);

        return \App\Http\Resources\UserResource::collection($freelancers);
    }


    public function show(FreelancerProfile $freelancer, FreelancerProfileService $profileService): JsonResponse
    {
        $profileDetails = $profileService->getProfileWithRelations($freelancer);

        return response()->json([
            'success' => true,
            'data' => new \App\Http\Resources\FreelancerResource($profileDetails)
        ]);
    }

    public function verify(\App\Models\User $freelancer, FreelancerProfileService $profileService): JsonResponse
    {
        $result = $profileService->verifyFreelancer($freelancer);

        return response()->json([
            'success' => $result['status'] === 200,
            'message' => $result['message']
        ], $result['status']);
    }
}
