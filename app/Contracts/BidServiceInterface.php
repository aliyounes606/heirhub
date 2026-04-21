<?php

namespace App\Contracts;

use App\Models\Bid;
use App\Models\User;

interface BidServiceInterface
{
    public function getBidDetails(Bid $bid): Bid;

    public function submitNewBid(User $freelancer, array $data): Bid;

    public function acceptBid(Bid $bid): Bid;

    public function rejectBid(Bid $bid): Bid;
}
