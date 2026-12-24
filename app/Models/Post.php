<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Post extends Model
{
    use SoftDeletes;

    protected $fillable = ['author_id', 'published_by', 'author_image_id', 'category_id', 'title', 'slug', 'legacy_id', 'excerpt', 'body', 'featured_image_id', 'status', 'published_at', 'meta_title', 'meta_description', 'canonical_url', 'og_title', 'og_description', 'og_image_id'];

    protected function casts(): array
    {
        return ['published_at' => 'datetime'];
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class);
    }

    public function featuredImage(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'featured_image_id');
    }

    public function authorImage(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'author_image_id');
    }
}
