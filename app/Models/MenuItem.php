<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MenuItem extends Model
{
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
