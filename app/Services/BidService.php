<?php

namespace App\Services;

use App\Contracts\BidServiceInterface;
use App\Models\Bid;
use App\Enums\BidStatus;
use App\Enums\ProjectStatus;
use App\Events\BidAccepted;
use App\Events\BidRejected;
use App\Services\ProjectService;
use Illuminate\Support\Facades\DB;
use App\Models\User;


class BidService implements BidServiceInterface
{
    /**
     * Is Eager Loading always the best option?
     * No, it is not always the best option. If we don't need the data in specific cases, Eager Loading 
     * will load the data in memory that we will never use (waste of resources).
     * * In this case, we are using Lazy Eager Loading via the load() function to load the relationships 
     * only if a certain condition is met.
     */
    public function getBidDetails(Bid $bid): Bid
    {

        if ($bid->status === BidStatus::Accepted) {
            $bid->load([
                'project.client:id,first_name,last_name,email',
                'attachments'
            ]);
        }

        return $bid;
    }

    public function submitNewBid(User $freelancer, array $data): Bid
    {
        return DB::transaction(function () use ($freelancer, $data) {

            $attachments = $data['attachments'] ?? [];
            unset($data['attachments']);

            $data['freelancer_id'] = $freelancer->id;
            $bid = Bid::create($data);

            if (!empty($attachments)) {
                foreach ($attachments as $file) {
                    $path = $file->store('bids/attachments', 'public');

                    $bid->attachments()->create([
                        'file_path' => $path,
                        'file_name' => $file->getClientOriginalName(),
                    ]);
                }
            }

            return $bid;
        });
    }

    /**
     * Accepts a bid and updates the bid status to accepted.
     * Updates the project status to in_progress.
     * Updates the status of all other bids on the project to rejected.
     *
     * Events are dispatched AFTER the transaction commits successfully,
     * so listeners never act on rolled-back state.
     *
     * @param Bid $bid The bid to be accepted.
     * @return Bid The updated bid.
     */
    public function acceptBid(Bid $bid): Bid
    {

        $competingBidIds = $bid->project->bids()
            ->where('id', '!=', $bid->id)
            ->pluck('id');

        DB::transaction(function () use ($bid) {

            $bid->update(['status' => BidStatus::Accepted->value]);

            $bid->project->update(['status' => ProjectStatus::InProgress->value]);

            $bid->project->bids()
                ->where('id', '!=', $bid->id)
                ->update(['status' => BidStatus::Rejected->value]);
        });

        ProjectService::invalidateCache();

        event(new BidAccepted($bid));

        // Dispatch BidRejected event for each auto-rejected competing bid
        if ($competingBidIds->isNotEmpty()) {
            $rejectedBids = Bid::whereIn('id', $competingBidIds)->get();
            foreach ($rejectedBids as $rejectedBid) {
                event(new BidRejected($rejectedBid));
            }
        }

        return $bid;
    }

    /**
     * Explicitly rejects a single bid.
     *
     * @param Bid $bid The bid to be rejected.
     * @return Bid The updated bid.
     */
    public function rejectBid(Bid $bid): Bid
    {
        $bid->update(['status' => BidStatus::Rejected->value]);

        event(new BidRejected($bid));

        return $bid;
    }
}