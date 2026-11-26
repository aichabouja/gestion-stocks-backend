<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class StockMovementSeeder extends Seeder
{
    public function run(): void
    {
        $movements = [
            ['13/11/2026', 'HP Pavilion 15', 'Entrée', 10, 'admin'],
            ['13/11/2026', 'Logitech G502', 'Entrée', 25, 'admin'],
            ['14/11/2026', 'Dell Inspiron 15', 'Entrée', 8, 'admin'],
            ['14/11/2026', 'HyperX Cloud II', 'Entrée', 12, 'gestionnaire'],
            ['15/11/2026', 'Logitech M185', 'Sortie', 5, 'gestionnaire'],
            ['15/11/2026', 'Samsung 24 pouces', 'Entrée', 9, 'admin'],
            ['16/11/2026', 'Kingston SSD 480GB', 'Sortie', 3, 'gestionnaire'],
            ['16/11/2026', 'TP-Link Archer C6', 'Entrée', 7, 'admin'],
            ['17/11/2026', 'Canon Pixma TS3440', 'Entrée', 4, 'admin'],
            ['17/11/2026', 'Corsair RAM 16GB', 'Sortie', 2, 'gestionnaire'],
        ];

        foreach ($movements as [$date, $product, $type, $quantity, $username]) {
            $createdAt = Carbon::createFromFormat('d/m/Y H:i', $date.' 10:00');

            $movement = new StockMovement([
                'product_id' => Product::where('name', $product)->value('id'),
                'user_id' => User::where('username', $username)->value('id'),
                'type' => $type,
                'quantity' => $quantity,
            ]);
            $movement->created_at = $createdAt;
            $movement->updated_at = $createdAt;
            $movement->save();
        }
    }
}
