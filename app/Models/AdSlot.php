<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdSlot extends Model
{
    protected $fillable = [
        'name',
        'location',
        'ad_code',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public static function getActiveMap(): array
    {
        return static::query()
            ->where('is_active', true)
            ->get()
            ->keyBy('location')
            ->map(fn (self $slot) => $slot->ad_code)
            ->toArray();
    }
}
