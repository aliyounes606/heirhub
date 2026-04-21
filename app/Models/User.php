<?php
namespace App\Models;

use App\Enums\UserRole;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\HasOneThrough;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasFactory, HasApiTokens;

    protected $guarded = [];

    protected $appends = ['full_name', 'join_date'];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        // we use the hashed cast to automatically hash the password when setting it
        'password' => 'hashed',
        'role' => UserRole::class,
        'is_verified' => 'boolean',
    ];


    protected function fullName(): Attribute
    {
        return Attribute::make(
            get: fn() => "{$this->first_name} {$this->last_name}"
        );
    }

    protected function joinDate(): Attribute
    {
        return Attribute::make(
            get: fn() => "Member since " . $this->created_at?->format('F Y')
        );
    }

    // we use the scopes to easily filter users based on their role and verification status
    public function scopeVerified(Builder $query): void
    {
        $query->where('is_verified', true);
    }

    public function scopeActiveFreelancers(Builder $query): void
    {
        $query->where('role', UserRole::Freelancer)
            ->where('is_verified', true)
            ->whereHas('profile', fn($q) => $q->where('availability', '!=', 'offline'));
    }



    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }

    public function profile()
    {
        return $this->hasOne(FreelancerProfile::class);
    }

    public function projects()
    {
        return $this->hasMany(Project::class, 'client_id');
    }

    public function bids(): HasMany
    {
        return $this->hasMany(Bid::class, 'freelancer_id');
    }

    public function skills()
    {
        return $this->belongsToMany(Skill::class, 'freelancer_skill')->withPivot('years_of_experience');
    }


    public function country(): HasOneThrough
    {
        return $this->hasOneThrough(
            Country::class,
            City::class,
            'id',
            'id',
            'city_id',
            'country_id'
        );
    }


    public function profileReviews(): HasManyThrough
    {
        return $this->hasManyThrough(
            Review::class,
            FreelancerProfile::class,
            'user_id',
            'reviewable_id',
            'id',
            'id'
        )->where('reviews.reviewable_type', FreelancerProfile::class);
    }
}