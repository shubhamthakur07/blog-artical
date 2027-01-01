<?php

namespace App\Models;

use App\Support\LocalCache;
use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'content',
        'meta_title',
        'meta_description',
        'schema_markup',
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
}
