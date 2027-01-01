<?php

namespace App\Support;

use Illuminate\Contracts\Cache\Repository;
use Illuminate\Support\Facades\Cache;

class LocalCache
{
    public static function store(): Repository
    {
        return Cache::store(app()->environment('testing') ? 'array' : 'file');
    }
}
