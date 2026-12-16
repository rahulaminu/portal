<?php

namespace App\Models;

use App\Models\Concerns\HasUniqueSlug;
use App\Support\PortalMedia;
use Database\Factories\PostFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'user_id',
    'type',
    'title',
    'slug',
    'category',
    'excerpt',
    'content',
    'image_path',
    'status',
    'published_at',
])]
class Post extends Model
{
    /** @use HasFactory<PostFactory> */
    use HasFactory, HasUniqueSlug;

    public const TYPE_NEWS = 'news';
    public const TYPE_ANNOUNCEMENT = 'announcement';
    public const STATUS_DRAFT = 'draft';
    public const STATUS_PUBLISHED = 'published';

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
        ];
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_PUBLISHED);
    }

    public function scopeOfType(Builder $query, string $type): Builder
    {
        return $query->where('type', $type);
    }

    public function imageUrl(): string
    {
        return PortalMedia::url($this->image_path, '/images/berita-default.svg');
    }

    public function formattedDate(): string
    {
        $date = $this->published_at ?? $this->created_at ?? now();

        return $date->locale('id')->translatedFormat('d M Y');
    }

    public function formattedFullDate(): string
    {
        $date = $this->published_at ?? $this->created_at ?? now();

        return $date->locale('id')->translatedFormat('d F Y');
    }
}
