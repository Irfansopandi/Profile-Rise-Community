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
        'price',
        'original_price',
        'description',
        'content',
        'image',
        'is_featured',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'original_price' => 'integer',
            'is_featured' => 'boolean',
        ];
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

        return $price <= 0 ? 'Rp.0' : 'Rp ' . number_format($price, 0, ',', '.');
    }

    public function formattedOriginalPrice(): ?string
    {
        if (! $this->hasDiscount()) {
            return null;
        }

        return 'Rp ' . number_format((int) $this->original_price, 0, ',', '.');
    }
}
