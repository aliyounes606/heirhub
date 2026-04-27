<?php
namespace App\Models;

use App\Enums\Availability;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Cache;

class FreelancerProfile extends Model
{
    protected $guarded = [];

    protected $appends = ['avatar', 'rating_display'];

    protected $casts = [
        'availability' => Availability::class,
        'portfolio_links' => 'array',
        'skills_summary' => 'array',
    ];


    // the price in hours is stored as an integer (cents) in the database, but we want to work with it as a decimal (dollars) in the application
    protected function hourlyRate(): Attribute
    {
        return Attribute::make(
            get: fn(?int $value) => $value ? $value / 100 : null,
            set: fn($value) => $value * 100,
        );
    }

    protected function phone(): Attribute
    {
        return Attribute::make(
            set: fn(?string $value) => $value ? preg_replace('/[^0-9+]/', '', $value) : null,
        );
    }

    protected function avatar(): Attribute
    {
        return Attribute::make(
            get: fn() => $this->avatar_url ?? asset('images/default-avatar.png')
        );
    }

    /**
     * Rating display accessor — checks multiple sources in priority order
     * to avoid unnecessary DB queries:
     *
     *  Cached value (set by RecalculateFreelancerRating job)
     *  Preloaded aggregate via withAvg('reviews', 'rating') — avoids N+1 in listings
     *  Live query fallback (acceptable for single-model views)
     */
    protected function ratingDisplay(): Attribute
    {
        return Attribute::make(
            get: function () {
                $cachedRating = Cache::get("freelancer_rating:{$this->id}");

                $avg = $cachedRating ?? $this->reviews_avg_rating ?? $this->reviews()->avg('rating');

                return $avg ? number_format((float) $avg, 1) . ' ⭐' : 'No reviews yet';
            }
        );
    }


    public function scopeAvailable(Builder $query): void
    {
        $query->where('availability', Availability::Available->value);
    }

    public function scopeTopRated(Builder $query): void
    {
        $query->withAvg('reviews', 'rating')
            ->orderByDesc('reviews_avg_rating');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function reviews()
    {
        return $this->morphMany(Review::class, 'reviewable');
    }
}