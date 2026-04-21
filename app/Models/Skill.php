<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Skill extends Model
{
    public $timestamps = false;
    protected $guarded = [];

    public function freelancers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'freelancer_skill')
            ->withPivot('years_of_experience');
    }
}