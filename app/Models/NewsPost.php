<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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
        'moderation_status',
        'submitted_by',
        'reviewed_by',
        'reviewed_at',
        'rejection_reason',
        'deletion_requested_at',
        'deletion_requested_by',
    ];

    protected function casts(): array
    {
        return [
            'published_at' => 'date',
            'views_count' => 'integer',
            'is_published' => 'boolean',
            'reviewed_at' => 'datetime',
            'deletion_requested_at' => 'datetime',
        ];
    }

    public function submittedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'submitted_by');
    }

    public function reviewedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function deletionRequestedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'deletion_requested_by');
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
