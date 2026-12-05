<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CourseAssignment extends Model
{
    use HasFactory;

    protected $fillable = [
        'uuid',
        'officer_id',
        'course_id',
        'training_requirement_rule_id',
        'assignment_source',
        'requirement_type',
        'assigned_at',
        'due_date',
        'status',
        'completed_at',
        'score',
    ];

    protected $casts = [
        'assigned_at' => 'datetime',
        'due_date' => 'date',
        'completed_at' => 'datetime',
    ];

    public function officer(): BelongsTo
    {
        return $this->belongsTo(Officer::class);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function requirementRule(): BelongsTo
    {
        return $this->belongsTo(TrainingRequirementRule::class, 'training_requirement_rule_id');
    }
}
