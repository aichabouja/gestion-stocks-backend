<?php

namespace App\Http\Controllers;

use App\Http\Resources\ProductResource;
use App\Http\Resources\StockMovementResource;
use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class StockMovementController extends Controller
{
    public function index()
    {
        return StockMovementResource::collection(
            StockMovement::with(['product', 'user'])->latest()->latest('id')->get()
        );
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'productId' => 'required|integer|exists:products,id',
            'type' => ['required', Rule::in(['Entrée', 'Sortie'])],
            'quantity' => 'required|integer|min:1',
        ], [
            'required' => 'Veuillez remplir tous les champs correctement.',
            'quantity.min' => 'La quantité doit être supérieure à 0.',
            'productId.exists' => 'Produit introuvable.',
        ]);

        return DB::transaction(function () use ($data, $request) {
            $product = Product::lockForUpdate()->findOrFail($data['productId']);

            if ($product->status === 'Inactif') {
                return response()->json(['message' => 'Ce produit est désactivé.'], 422);
            }

            if ($data['type'] === 'Sortie' && $data['quantity'] > $product->stock) {
                return response()->json([
                    'message' => "Stock insuffisant. Stock disponible : {$product->stock}",
                ], 422);
            }

            $wasLow = $product->isLowStock();
            $oldStock = $product->stock;

            $product->stock = $data['type'] === 'Entrée'
                ? $product->stock + $data['quantity']
                : $product->stock - $data['quantity'];
            $product->save();

            $movement = StockMovement::create([
                'product_id' => $product->id,
                'user_id' => $request->user()->id,
                'type' => $data['type'],
                'quantity' => $data['quantity'],
            ]);

            $product->createAlertIfNeeded($wasLow, $oldStock);

            return response()->json([
                'movement' => new StockMovementResource($movement->load(['product', 'user'])),
                'product' => new ProductResource($product->load('category')),
            ], 201);
        });
    }
}
