<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SitemapEntry extends Model
{
    protected $fillable = [
        'title',
        'url',
        'changefreq',
        'priority',
        'lastmod',
        'images',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'priority' => 'float',
            'lastmod' => 'date',
            'images' => 'array',
            'is_active' => 'boolean',
        ];
    }
}
