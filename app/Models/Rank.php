<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Rank extends Model
{
    use HasFactory;

    protected $fillable = [
        'uuid',
        'name',
        'code',
        'level',
        'description',
        'status',
    ];

    public function officers(): HasMany
    {
        return $this->hasMany(Officer::class);
    }

    public function requirementRules(): HasMany
    {
        return $this->hasMany(TrainingRequirementRule::class);
    }
}
