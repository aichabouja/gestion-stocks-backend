<?php

namespace App\Http\Controllers;

use App\Http\Resources\ProductResource;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    private array $messages = [
        'required' => 'Veuillez remplir tous les champs.',
        'barcode.regex' => 'Le code-barres doit contenir entre 8 et 13 chiffres.',
        'barcode.unique' => 'Ce code-barres est déjà utilisé par un autre produit.',
        'category.exists' => "Cette catégorie n'existe pas.",
        'price.min' => 'Le prix ne peut pas être négatif.',
        'minStock.min' => 'Le seuil minimal ne peut pas être négatif.',
    ];

    public function index()
    {
        return ProductResource::collection(
            Product::with('category')->orderBy('name')->get()
        );
    }

    public function store(Request $request)
    {
        $data = $this->validateProduct($request);

        $product = Product::create([
            'reference' => Product::generateReference(),
            'barcode' => $data['barcode'],
            'name' => $data['name'],
            'category_id' => Category::where('name', $data['category'])->value('id'),
            'price' => $data['price'],
            'stock' => 0,
            'min_stock' => $data['minStock'],
            'status' => 'Actif',
        ]);

        return (new ProductResource($product->load('category')))
            ->response()
            ->setStatusCode(201);
    }

    public function update(Request $request, Product $product)
    {
        $data = $this->validateProduct($request, $product);

        $wasLow = $product->isLowStock();
        $oldStock = $product->stock;

        $product->update([
            'barcode' => $data['barcode'],
            'name' => $data['name'],
            'category_id' => Category::where('name', $data['category'])->value('id'),
            'price' => $data['price'],
            'min_stock' => $data['minStock'],
        ]);

        $product->createAlertIfNeeded($wasLow, $oldStock);

        return new ProductResource($product->load('category'));
    }

    public function toggleStatus(Product $product)
    {
        $wasLow = $product->isLowStock();

        $product->update([
            'status' => $product->status === 'Inactif' ? 'Actif' : 'Inactif',
        ]);

        $product->createAlertIfNeeded($wasLow, $product->stock);

        return new ProductResource($product->load('category'));
    }

    public function destroy(Product $product)
    {
        if ($product->stockMovements()->exists()) {
            return response()->json([
                'message' => "« {$product->name} » a des mouvements de stock et ne peut pas être supprimé. Désactivez-le plutôt.",
            ], 422);
        }

        $product->delete();

        return response()->noContent();
    }

    private function validateProduct(Request $request, ?Product $product = null): array
    {
        return $request->validate([
            'barcode' => [
                'required',
                'regex:/^\d{8,13}$/',
                Rule::unique('products')->ignore($product?->id),
            ],
            'name' => 'required|string|max:255',
            'category' => 'required|string|exists:categories,name',
            'price' => 'required|numeric|min:0',
            'minStock' => 'required|integer|min:0',
        ], $this->messages);
    }
}
