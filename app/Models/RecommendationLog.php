<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RecommendationLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'borrowing_id',
        'building_id',
        'step',
        'constraint_result',
        'status',
        'reason_code',
        'recommendation_reason',
        'priority_score',
        'ranking',
    ];

    public function borrowing(): BelongsTo
    {
        return $this->belongsTo(Borrowing::class);
    }

    public function building(): BelongsTo
    {
        return $this->belongsTo(Building::class);
    }
}
