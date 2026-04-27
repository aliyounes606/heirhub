<?php

namespace App\Jobs;

use App\Mail\BidRejectedMail;
use App\Models\Bid;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendBidRejectedNotification implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;


    public int $tries = 5;


    public array $backoff = [10, 30, 60, 120, 300];

    public function __construct(public Bid $bid)
    {
    }


    public function handle(): void
    {
        $this->bid->loadMissing(['freelancer', 'project']);

        Mail::to($this->bid->freelancer->email)
            ->send(new BidRejectedMail($this->bid));
    }
}
