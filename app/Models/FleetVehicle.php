<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class FleetVehicle extends Model
{
    use SoftDeletes;

    protected $fillable = ['name', 'badge', 'image_id', 'image_alt', 'enquiry_label', 'position', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function image(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'image_id');
    }

    public function features(): HasMany
    {
        return $this->hasMany(FleetFeature::class)->orderBy('position');
    }
}
