<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OfficerRankHistory extends Model
{
    public $timestamps = false;

    protected $table = 'officer_rank_history';

    protected $fillable = [
        'officer_id',
        'rank_id',
        'promoted_at',
        'authorized_by_user_id',
        'remarks',
        'created_at',
    ];

    public function officer(): BelongsTo
    {
        return $this->belongsTo(Officer::class);
    }

    public function rank(): BelongsTo
    {
        return $this->belongsTo(Rank::class);
    }

    public function authorizedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'authorized_by_user_id');
    }
}
