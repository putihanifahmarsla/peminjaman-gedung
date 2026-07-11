<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RecommendationSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'borrowing_id',
        'execution_time_ms',
        'checked_buildings',
        'valid_candidates',
        'backtracking_count',
        'solution_found',
    ];

    protected $casts = [
        'execution_time_ms' => 'float',
        'checked_buildings' => 'integer',
        'valid_candidates' => 'integer',
        'backtracking_count' => 'integer',
        'solution_found' => 'boolean',
    ];

    /**
     * Relasi ke Borrowing
     */
    public function borrowing()
    {
        return $this->belongsTo(Borrowing::class);
    }

    /**
     * Relasi ke Recommendation Log
     */
    public function logs()
    {
        return $this->hasMany(
            RecommendationLog::class,
            'recommendation_session_id'
        );
    }
}
