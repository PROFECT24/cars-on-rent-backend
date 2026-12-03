<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PageSeo extends Model
{
    protected $fillable = ['page_id', 'meta_title', 'meta_description', 'canonical_url', 'og_title', 'og_description', 'og_image_id'];

    public function page(): BelongsTo
    {
        return $this->belongsTo(Page::class);
    }

    public function ogImage(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'og_image_id');
    }
}
