<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StockMovementResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'date' => $this->created_at->format('d/m/Y'),
            'productId' => $this->product_id,
            'product' => $this->product?->name,
            'type' => $this->type,
            'quantity' => $this->quantity,
            'user' => $this->user
                ? ($this->user->role === 'Administrateur' ? 'Admin' : 'Gestionnaire')
                : '—',
        ];
    }
}
