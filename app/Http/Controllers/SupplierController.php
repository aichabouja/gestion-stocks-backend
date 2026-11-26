<?php

namespace App\Http\Controllers;

use App\Http\Resources\SupplierResource;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SupplierController extends Controller
{
    private array $messages = [
        'required' => 'Veuillez remplir tous les champs.',
        'name.unique' => 'Ce fournisseur existe déjà.',
    ];

    public function index()
    {
        return SupplierResource::collection(Supplier::orderBy('name')->get());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:150|unique:suppliers',
            'products' => 'required|string|max:255',
            'productsCount' => 'nullable|integer|min:0',
        ], $this->messages);

        $supplier = Supplier::create([
            'name' => $data['name'],
            'products' => $data['products'],
            'products_count' => $data['productsCount'] ?? 0,
        ]);

        return (new SupplierResource($supplier))->response()->setStatusCode(201);
    }

    public function update(Request $request, Supplier $supplier)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150', Rule::unique('suppliers')->ignore($supplier->id)],
            'products' => 'required|string|max:255',
            'productsCount' => 'nullable|integer|min:0',
        ], $this->messages);

        $supplier->update([
            'name' => $data['name'],
            'products' => $data['products'],
            'products_count' => $data['productsCount'] ?? $supplier->products_count,
        ]);

        return new SupplierResource($supplier);
    }

    public function destroy(Supplier $supplier)
    {
        $supplier->delete();

        return response()->noContent();
    }
}
