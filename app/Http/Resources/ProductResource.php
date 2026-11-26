<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'reference' => $this->reference,
            'barcode' => $this->barcode,
            'name' => $this->name,
            'category' => $this->category?->name,
            'price' => $this->price,
            'stock' => $this->stock,
            'minStock' => $this->min_stock,
            'status' => $this->status,
            'realStock' => '',
        ];
    }
}
