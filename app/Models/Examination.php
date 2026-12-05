<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Examination extends Model
{
    use HasFactory;

    protected $fillable = [
        'uuid',
        'exam_code',
        'title',
        'instructions',
        'window_starts_at',
        'window_ends_at',
        'duration_minutes',
        'pass_mark_percentage',
        'status',
    ];

    protected $casts = [
        'window_starts_at' => 'datetime',
        'window_ends_at' => 'datetime',
    ];

    public function attempts(): HasMany
    {
        return $this->hasMany(ExaminationAttempt::class);
    }
}
