<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StockAlertResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'productId' => $this->product_id,
            'type' => $this->type,
            'message' => $this->message,
            'date' => $this->created_at->format('d/m/Y'),
            'read' => $this->is_read,
        ];
    }
}
