<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = [
        'slug',
        'category',
        'title',
        'description',
        'lead',
        'overview',
        'image',
        'gallery',
        'deliverables',
        'ideal_for',
        'is_published',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'gallery' => 'array',
            'deliverables' => 'array',
            'ideal_for' => 'array',
            'is_published' => 'boolean',
        ];
    }
}
