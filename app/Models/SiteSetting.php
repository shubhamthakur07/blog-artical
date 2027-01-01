<?php

namespace App\Models;

use App\Services\ImageUploadService;
use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    protected $fillable = ['key', 'value'];

    public static function defaults(): array
    {
        return [
            'site_name' => 'Hearth & Whisk',
            'site_tagline' => 'Everyday Recipes, Seasonal Stories & Warm Kitchen Inspiration',
            'site_logo' => null,
            'primary_color' => '#6fb3b8',
            'background_color' => '#f3ecd8',
            'footer_copyright' => '© ' . date('Y') . ' Hearth & Whisk. All rights reserved.',
            'social_facebook' => '',
            'social_instagram' => '',
            'social_pinterest' => '',
            'social_twitter' => '',
            'social_youtube' => '',
            'default_meta_title' => 'Hearth & Whisk — Recipes, Lifestyle & Magazine',
            'default_meta_description' => 'Discover comforting recipes, thoughtful kitchen guides, and inspiring seasonal stories.',
            'default_schema_markup' => '',
            'head_scripts' => '',
            'body_scripts' => '',
        ];
    }

    public static function getAllMap(): array
    {
        $stored = static::query()->pluck('value', 'key')->toArray();
        $merged = array_merge(static::defaults(), $stored);
        $merged['site_logo_url'] = ImageUploadService::resolveUrl($merged['site_logo'] ?? null);

        return $merged;
    }

    public static function setMany(array $values): void
    {
        foreach ($values as $key => $value) {
            static::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }
    }
}
