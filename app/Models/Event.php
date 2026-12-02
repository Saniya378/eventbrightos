<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = [
        'slug',
        'category',
        'title',
        'subtitle',
        'image',
        'format',
        'focus',
        'summary',
        'highlights',
        'is_published',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'highlights' => 'array',
            'is_published' => 'boolean',
        ];
    }
}
