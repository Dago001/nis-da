<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Officer extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'uuid',
        'user_id',
        'service_number',
        'first_name',
        'middle_name',
        'surname',
        'rank_id',
        'zone_id',
        'command_id',
        'formation_id',
        'department_id',
        'unit_id',
        'photograph_path',
        'onboarding_source',
        'compliance_status',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function rank(): BelongsTo
    {
        return $this->belongsTo(Rank::class);
    }

    public function zone(): BelongsTo
    {
        return $this->belongsTo(OrganizationalUnit::class, 'zone_id');
    }

    public function command(): BelongsTo
    {
        return $this->belongsTo(OrganizationalUnit::class, 'command_id');
    }

    public function formation(): BelongsTo
    {
        return $this->belongsTo(OrganizationalUnit::class, 'formation_id');
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(OrganizationalUnit::class, 'department_id');
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(OrganizationalUnit::class, 'unit_id');
    }

    public function rankHistory(): HasMany
    {
        return $this->hasMany(OfficerRankHistory::class)->orderBy('promoted_at', 'desc');
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(CourseAssignment::class);
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    public function certificates(): HasMany
    {
        return $this->hasMany(Certificate::class);
    }

    public function getFullNameAttribute(): string
    {
        $name = $this->first_name;
        if ($this->middle_name) {
            $name .= ' ' . $this->middle_name;
        }
        $name .= ' ' . $this->surname;
        return $name;
    }
}
