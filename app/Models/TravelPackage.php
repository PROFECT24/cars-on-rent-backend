<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class TravelPackage extends Model
{
    use SoftDeletes;

    protected $fillable = ['title', 'description', 'itinerary', 'price', 'image_id', 'badge', 'region', 'duration', 'group_size', 'vehicle', 'inclusions', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean', 'inclusions' => 'array', 'itinerary' => 'array'];
    }

    public function image(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'image_id');
    }

    public function images(): BelongsToMany
    {
        return $this->belongsToMany(Media::class, 'travel_package_images')
            ->withPivot('position')
            ->orderByPivot('position');
    }
}
