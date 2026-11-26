<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockAlert extends Model
{
    protected $fillable = ['product_id', 'type', 'message', 'is_read'];

    protected function casts(): array
    {
        return [
            'is_read' => 'boolean',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public static function createFor(Product $product): self
    {
        $isEmpty = $product->stock === 0;

        return static::create([
            'product_id' => $product->id,
            'type' => $isEmpty ? 'danger' : 'warning',
            'message' => $isEmpty
                ? "« {$product->name} » est en rupture de stock."
                : "« {$product->name} » a atteint son seuil minimal (stock : {$product->stock}, seuil : {$product->min_stock}).",
            'is_read' => false,
        ]);
    }
}
