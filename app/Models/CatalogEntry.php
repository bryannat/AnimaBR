<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CatalogEntry extends Model
{
    protected $fillable = [
        'title', 'slug', 'type', 'summary', 'description', 'image', 'accent',
        'year', 'status', 'genre', 'technique', 'platform', 'studio', 'creator',
        'featured_video', 'official_url', 'social_url', 'sources', 'metadata', 'verified', 'featured',
    ];

    protected function casts(): array
    {
        return [
            'year' => 'integer',
            'sources' => 'array',
            'metadata' => 'array',
            'verified' => 'boolean',
            'featured' => 'boolean',
        ];
    }
}
