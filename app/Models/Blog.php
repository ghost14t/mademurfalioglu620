<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Blog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'destination',
        'best_season',
        'budget',
        'slug',
        'meta_title',
        'meta_description',
        'tags',
        'excerpt',
        'content',
        'cover_image',
        'is_published',
        'published_at',
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'published_at' => 'datetime',
        'views_count' => 'integer',
        'likes_count' => 'integer',
        'dislikes_count' => 'integer',
        'shares_count' => 'integer',
        'tags' => 'array',
    ];

    /**
     * Ek özellik #40: Yazı oluşturma / güncelleme / silme işlemleri etkinlik günlüğüne yazılır.
     */
    protected static function booted(): void
    {
        static::created(fn (Blog $blog) => ActivityLog::record('oluşturdu', $blog, '"'.$blog->title.'" yazısını oluşturdu.'));
        static::updated(function (Blog $blog) {
            // Sadece okunma/beğeni sayaçları değiştiyse günlüğe yazma.
            $changes = array_diff(array_keys($blog->getChanges()), ['views_count', 'likes_count', 'dislikes_count', 'updated_at']);
            if ($changes) {
                ActivityLog::record('güncelledi', $blog, '"'.$blog->title.'" yazısını güncelledi ('.implode(', ', $changes).').');
            }
        });
        static::deleted(fn (Blog $blog) => ActivityLog::record('sildi', $blog, '"'.$blog->title.'" yazısını sildi.'));
    }

    /**
     * Ek özellik #1: Tahmini okuma süresi (dakikada ~200 kelime).
     */
    public function getReadingTimeAttribute(): int
    {
        $text = trim(strip_tags((string) $this->content));
        $words = $text === '' ? 0 : count(preg_split('/\s+/u', $text));

        return max(1, (int) ceil($words / 200));
    }

    public function readers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'reading_list_items')->withTimestamps();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class)->withTimestamps();
    }

    public function comments(): HasMany
    {
        return $this->hasMany(BlogComment::class);
    }

    public function pageVisits(): HasMany
    {
        return $this->hasMany(PageVisit::class);
    }

    public function scopeVisibleToPublic(Builder $query): Builder
    {
        return $query->where('is_published', true)
            ->where(function (Builder $query) {
                $query->whereNull('published_at')
                    ->orWhere('published_at', '<=', now());
            });
    }
}
