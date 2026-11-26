<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'reference',
        'barcode',
        'name',
        'category_id',
        'price',
        'stock',
        'min_stock',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'float',
            'stock' => 'integer',
            'min_stock' => 'integer',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }

    public function stockAlerts(): HasMany
    {
        return $this->hasMany(StockAlert::class);
    }

    public function isLowStock(): bool
    {
        return $this->status === 'Actif' && $this->stock <= $this->min_stock;
    }

    public static function generateReference(): string
    {
        $last = static::query()
            ->pluck('reference')
            ->map(fn ($reference) => (int) str_replace('PRD-', '', $reference))
            ->max() ?? 0;

        return 'PRD-'.str_pad((string) ($last + 1), 4, '0', STR_PAD_LEFT);
    }

    public function createAlertIfNeeded(bool $wasLow, int $oldStock): void
    {
        if (! $this->isLowStock()) {
            return;
        }

        $justBecameLow = ! $wasLow;
        $justBecameEmpty = $this->stock === 0 && $oldStock !== 0;

        if ($justBecameLow || $justBecameEmpty) {
            StockAlert::createFor($this);
        }
    }
}
