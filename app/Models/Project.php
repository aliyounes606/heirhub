<?php

namespace App\Models;

use App\Enums\ProjectStatus;
use App\Enums\BudgetType;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Carbon\Carbon;

class Project extends Model
{
    protected $guarded = [];

    protected $appends = ['formatted_budget', 'time_left'];

    protected $casts = [
        'budget_type' => BudgetType::class,
        'status' => ProjectStatus::class,
        'deadline' => 'datetime',
    ];


    protected function budgetAmount(): Attribute
    {
        return Attribute::make(
            get: fn($value) => $value / 100,
            set: fn($value) => $value * 100,
        );
    }

    protected function formattedBudget(): Attribute
    {
        return Attribute::make(
            get: fn() => match ($this->budget_type) {
                BudgetType::Fixed => ($this->budget_amount) . " USD",
                BudgetType::Hourly => "$" . ($this->budget_amount) . "/hr",
                default => 'Unknown',
            }
        );
    }

    protected function timeLeft(): Attribute
    {
        return Attribute::make(
            get: fn() => $this->deadline->isPast()
            ? 'Expired'
            : $this->deadline->diffInDays(now()) . ' days left'
        );
    }


    public function scopeOpen(Builder $query): void
    {
        $query->where('status', ProjectStatus::Open->value);
    }

    public function scopeMinBudget(Builder $query, int $amount): void
    {
        // we multiply by 100 because the budget is stored as cents in the database
        $query->where('budget_amount', '>=', $amount * 100);
    }

    public function scopePublishedThisMonth(Builder $query): void
    {
        $query->whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year);
    }


    public function client()
    {
        return $this->belongsTo(User::class, 'client_id');
    }
    public function tags()
    {
        return $this->belongsToMany(Tag::class, 'project_tag');
    }
    public function bids()
    {
        return $this->hasMany(Bid::class);
    }
    public function attachments()
    {
        return $this->morphMany(Attachment::class, 'attachable');
    }
    public function reviews()
    {
        return $this->morphMany(Review::class, 'reviewable');
    }
}
