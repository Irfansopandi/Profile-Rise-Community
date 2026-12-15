<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Program extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'category',
        'mode',
        'price',
        'original_price',
        'event_date',
        'event_time',
        'location',
        'maps_url',
        'meeting_url',
        'quota',
        'registered_count',
        'description',
        'content',
        'benefits',
        'image',
        'is_featured',
        'is_registration_open',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'original_price' => 'integer',
            'quota' => 'integer',
            'registered_count' => 'integer',
            'benefits' => 'array',
            'is_featured' => 'boolean',
            'is_registration_open' => 'boolean',
        ];
    }

    public function isFree(): bool
    {
        return (int) ($this->price ?? 0) <= 0;
    }

    public function hasDiscount(): bool
    {
        return $this->original_price !== null && $this->original_price > (int) $this->price;
    }

    public function discountPercent(): int
    {
        if (! $this->hasDiscount() || $this->original_price <= 0) {
            return 0;
        }

        return (int) round((($this->original_price - (int) $this->price) / $this->original_price) * 100);
    }

    public function formattedPrice(): string
    {
        $price = (int) ($this->price ?? 0);

        return $price <= 0 ? 'Gratis' : 'Rp ' . number_format($price, 0, ',', '.');
    }

    public function formattedOriginalPrice(): ?string
    {
        if (! $this->hasDiscount()) {
            return null;
        }

        return 'Rp ' . number_format((int) $this->original_price, 0, ',', '.');
    }

    public function isRegistrationOpen(): bool
    {
        $flag = $this->getAttribute('is_registration_open');

        return $flag === null ? true : (bool) $flag;
    }

    public function quotaSummary(): array
    {
        $quota = $this->getAttribute('quota');
        $registered = $this->getAttribute('registered_count');

        if ($quota === null || (int) $quota <= 0) {
            return [
                'has_quota' => false,
                'total' => null,
                'registered' => $registered !== null ? max(0, (int) $registered) : null,
                'remaining' => null,
                'percent' => 0,
            ];
        }

        $total = (int) $quota;
        $registeredCount = max(0, (int) ($registered ?? 0));
        $remaining = max(0, $total - $registeredCount);
        $percent = (int) min(100, round(($registeredCount / $total) * 100));

        return [
            'has_quota' => true,
            'total' => $total,
            'registered' => $registeredCount,
            'remaining' => $remaining,
            'percent' => $percent,
        ];
    }

    public function isQuotaFull(): bool
    {
        $summary = $this->quotaSummary();

        return $summary['has_quota'] && $summary['remaining'] <= 0;
    }

    public function benefitsList(): array
    {
        $raw = $this->getAttribute('benefits');

        if (is_array($raw)) {
            return array_values(array_filter(array_map('trim', $raw)));
        }

        if (is_string($raw) && trim($raw) !== '') {
            $decoded = json_decode($raw, true);
            if (is_array($decoded)) {
                return array_values(array_filter(array_map('trim', $decoded)));
            }

            return array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $raw))));
        }

        return [];
    }
}
