<?php

namespace App\Models;

use App\Support\LocalCache;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MenuItem extends Model
{
    private const CACHE_KEY = 'active_menu_items_v1';

    protected $fillable = [
        'label',
        'type',
        'reference_id',
        'url',
        'sort_order',
        'open_in_new_tab',
        'is_active',
    ];

    protected $casts = [
        'reference_id' => 'integer',
        'sort_order' => 'integer',
        'open_in_new_tab' => 'boolean',
        'is_active' => 'boolean',
    ];

    protected $appends = ['resolved_url'];

    protected static function booted(): void
    {
        static::saved(fn () => static::clearCache());
        static::deleted(fn () => static::clearCache());
    }

    public static function getCachedActive(): Collection
    {
        return LocalCache::store()->remember(self::CACHE_KEY, 300, function () {
            return static::with(['category:id,slug', 'page:id,slug'])
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get();
        });
    }

    public static function clearCache(): void
    {
        LocalCache::store()->forget(self::CACHE_KEY);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'reference_id');
    }

    public function page(): BelongsTo
    {
        return $this->belongsTo(Page::class, 'reference_id');
    }

    public function getResolvedUrlAttribute(): string
    {
        return match ($this->type) {
            'home' => '/',
            'category' => $this->category ? '/category/' . $this->category->slug : '#',
            'page' => $this->page ? '/' . $this->page->slug : '#',
            default => $this->url ?: '#',
        };
    }
}
