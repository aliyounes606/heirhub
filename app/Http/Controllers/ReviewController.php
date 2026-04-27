<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Http\Requests\StoreReviewRequest;
use App\Http\Resources\ReviewResource;
use App\Services\ReviewService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index(Request $request, ReviewService $service)
    {
        $reviews = $service->getReviewsList($request);
        return ReviewResource::collection($reviews);
    }

    public function show(Review $review, ReviewService $service): JsonResponse
    {
        $reviewDetails = $service->getReviewDetails($review);

        return response()->json([
            'success' => true,
            'data' => new ReviewResource($reviewDetails)
        ]);
    }

    public function store(StoreReviewRequest $request, ReviewService $service): JsonResponse
    {
        $review = $service->createReview($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'تم إضافة التقييم بنجاح',
            'data' => new ReviewResource($review)
        ], 201);
    }
}
