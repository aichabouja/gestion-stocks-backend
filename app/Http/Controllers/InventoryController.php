<?php

namespace App\Http\Controllers;

use App\Http\Resources\ProductResource;
use App\Http\Resources\StockMovementResource;
use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InventoryController extends Controller
{
    public function apply(Request $request)
    {
        $data = $request->validate([
            'counts' => 'required|array|min:1',
            'counts.*.productId' => 'required|integer|exists:products,id',
            'counts.*.realStock' => 'required|integer|min:0',
        ], [
            'counts.required' => "Saisissez le stock réel d'au moins un produit.",
            'counts.*.realStock.min' => 'Le stock réel ne peut pas être négatif.',
        ]);

        $result = DB::transaction(function () use ($data, $request) {
            $products = [];
            $movements = [];

            foreach ($data['counts'] as $count) {
                $product = Product::lockForUpdate()->findOrFail($count['productId']);
                $difference = $count['realStock'] - $product->stock;

                if ($difference !== 0) {
                    $wasLow = $product->isLowStock();
                    $oldStock = $product->stock;

                    $movements[] = StockMovement::create([
                        'product_id' => $product->id,
                        'user_id' => $request->user()->id,
                        'type' => $difference > 0 ? 'Entrée' : 'Sortie',
                        'quantity' => abs($difference),
                    ])->load(['product', 'user']);

                    $product->stock = $count['realStock'];
                    $product->save();

                    $product->createAlertIfNeeded($wasLow, $oldStock);
                }

                $products[] = $product->load('category');
            }

            return compact('products', 'movements');
        });

        return response()->json([
            'products' => ProductResource::collection($result['products']),
            'movements' => StockMovementResource::collection($result['movements']),
        ]);
    }
}
