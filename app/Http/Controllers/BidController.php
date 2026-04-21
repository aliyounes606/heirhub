<?php
namespace App\Http\Controllers;

use App\Models\Bid;
use App\Http\Requests\StoreBidRequest;
use App\Http\Resources\BidResource;
use App\Contracts\BidServiceInterface;
use Illuminate\Http\JsonResponse;

class BidController extends Controller
{
    public function __construct(private BidServiceInterface $bidService)
    {
    }

    public function store(StoreBidRequest $request): JsonResponse
    {

        $bid = $this->bidService->submitNewBid($request->user(), $request->validated());

        return response()->json([
            'success' => true,
            'message' => 'تم تقديم العرض بنجاح',
            'data' => new BidResource($bid)
        ], 201);
    }


    public function show(Bid $bid): JsonResponse
    {
        $bidDetails = $this->bidService->getBidDetails($bid);

        return response()->json([
            'success' => true,
            'data' => new BidResource($bidDetails)
        ]);
    }

    public function accept(Bid $bid): JsonResponse
    {
        // only the client who owns this project can accept its bids
        abort_unless($bid->project->client_id === auth()->id(), 403, 'ليس لديك صلاحية لقبول هذا العرض.');

        $bid = $this->bidService->acceptBid($bid);

        return response()->json([
            'success' => true,
            'message' => 'تم قبول العرض بنجاح',
            'data' => new BidResource($bid)
        ]);
    }

    public function reject(Bid $bid): JsonResponse
    {
        // only the client who owns this project can reject its bids
        abort_unless($bid->project->client_id === auth()->id(), 403, 'ليس لديك صلاحية لرفض هذا العرض.');

        $bid = $this->bidService->rejectBid($bid);

        return response()->json([
            'success' => true,
            'message' => 'تم رفض العرض',
            'data' => new BidResource($bid)
        ]);
    }
}