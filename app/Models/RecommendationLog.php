<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RecommendationLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'recommendation_session_id',
        'borrowing_id',
        'building_id',
        'step',
        'constraint_result',
        'status',
        'reason_code',
        'recommendation_reason',
        'priority_score',
        'capacity_gap',
        'ranking',
    ];

    public function borrowing(): BelongsTo
    {
        return $this->belongsTo(Borrowing::class);
    }

    public function session()
    {
        return $this->belongsTo(RecommendationSession::class, 'recommendation_session_id');
    }

    public function building()
    {
        return $this->belongsTo(Building::class);
    }
}
