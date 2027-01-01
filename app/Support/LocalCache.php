<?php

namespace App\Support;

use Illuminate\Contracts\Cache\Repository;
use Illuminate\Support\Facades\Cache;

class LocalCache
{
    private const CONTENT_VERSION_KEY = 'public_content_version_v1';

    public static function store(): Repository
    {
        return Cache::store(app()->environment('testing') ? 'array' : 'file');
    }

    public static function contentVersion(): int
    {
        return (int) static::store()->get(self::CONTENT_VERSION_KEY, 1);
    }

    public static function bumpContentVersion(): void
    {
        $store = static::store();
        $next = ((int) $store->get(self::CONTENT_VERSION_KEY, 1)) + 1;
        $store->forever(self::CONTENT_VERSION_KEY, $next);
    }
}
