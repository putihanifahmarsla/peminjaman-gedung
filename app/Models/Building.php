<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Building extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'building_name',
        'location',
        'latitude',
        'longitude',
        'room_type',
        'capacity',
        'image',
        'description',
        'status',
    ];

    public function facilities(): BelongsToMany
    {
        return $this->belongsToMany(Facility::class, 'building_facilities');
    }

    public function borrowings(): HasMany
    {
        return $this->hasMany(Borrowing::class);
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(BuildingSchedule::class);
    }

    public function images()
    {
        return $this->hasMany(BuildingImage::class);
    }
}
