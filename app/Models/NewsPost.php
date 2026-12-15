<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NewsPost extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'category',
        'author_name',
        'excerpt',
        'content',
        'image',
        'published_at',
        'views_count',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'published_at' => 'date',
            'views_count' => 'integer',
            'is_published' => 'boolean',
        ];
    }

    public function authorDisplay(): string
    {
        $author = $this->getAttribute('author_name');

        return filled($author) ? (string) $author : 'Tim Redaksi RISE';
    }

    public function viewsDisplay(): int
    {
        return max(0, (int) ($this->getAttribute('views_count') ?? 0));
    }
}
