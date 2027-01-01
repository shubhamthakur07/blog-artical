<?php

namespace App\Models;

use App\Support\LocalCache;
use Illuminate\Database\Eloquent\Model;

class AdSlot extends Model
{
    private const CACHE_KEY = 'active_ad_slots_v1';

    protected $fillable = [
        'name',
        'location',
        'ad_code',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::saved(fn () => static::clearCache());
        static::deleted(fn () => static::clearCache());
    }

    public static function getActiveMap(): array
    {
        return static::query()
            ->where('is_active', true)
            ->get()
            ->keyBy('location')
            ->map(fn (self $slot) => $slot->ad_code)
            ->toArray();
    }

    public static function getCachedActiveMap(): array
    {
        return LocalCache::store()->remember(self::CACHE_KEY, 300, fn () => static::getActiveMap());
    }

    public static function clearCache(): void
    {
        LocalCache::store()->forget(self::CACHE_KEY);
    }
}
