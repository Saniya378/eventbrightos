<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Video extends Model
{
    protected $fillable = [
        'youtube_id',
        'title',
        'source_caption',
        'category',
        'thumbnail',
        'is_published',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
        ];
    }

    /**
     * Extract a YouTube 11-character video ID from a URL or raw ID.
     */
    public static function extractYoutubeId(string $input): ?string
    {
        $trimmed = trim($input);
        if (preg_match('/^[A-Za-z0-9_-]{11}$/', $trimmed)) {
            return $trimmed;
        }

        if (preg_match('~(?:youtube\.com/(?:shorts/|embed/|watch\?v=)|youtu\.be/)([A-Za-z0-9_-]{11})~', $trimmed, $matches)) {
            return $matches[1];
        }

        return null;
    }
}
