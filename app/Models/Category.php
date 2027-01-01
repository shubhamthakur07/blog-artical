<?php

namespace App\Models;

use App\Support\LocalCache;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::saved(function () {
            MenuItem::clearCache();
            LocalCache::bumpContentVersion();
        });
        static::deleted(function () {
            MenuItem::clearCache();
            LocalCache::bumpContentVersion();
        });
    }

    public function articles(): HasMany
    {
        return $this->hasMany(Article::class);
    }
}
