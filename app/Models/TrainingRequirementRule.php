<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TrainingRequirementRule extends Model
{
    use HasFactory;

    protected $fillable = [
        'uuid',
        'title',
        'rank_id',
        'department_id',
        'formation_id',
        'command_id',
        'course_id',
        'requirement_type',
        'due_days_after_assignment',
        'validity_months',
        'status',
        'created_by_user_id',
    ];

    public function rank(): BelongsTo
    {
        return $this->belongsTo(Rank::class);
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(OrganizationalUnit::class, 'department_id');
    }

    public function formation(): BelongsTo
    {
        return $this->belongsTo(OrganizationalUnit::class, 'formation_id');
    }

    public function command(): BelongsTo
    {
        return $this->belongsTo(OrganizationalUnit::class, 'command_id');
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_user_id');
    }
}
