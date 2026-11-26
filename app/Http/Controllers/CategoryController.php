<?php

namespace App\Http\Controllers;

use App\Http\Resources\CategoryResource;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index()
    {
        return CategoryResource::collection(
            Category::withCount('products')->orderBy('name')->get()
        );
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100|unique:categories',
        ], [
            'name.required' => 'Veuillez saisir un nom.',
            'name.unique' => 'Cette catégorie existe déjà.',
        ]);

        $category = Category::create($data)->loadCount('products');

        return (new CategoryResource($category))->response()->setStatusCode(201);
    }

    public function update(Request $request, Category $category)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('categories')->ignore($category->id)],
        ], [
            'name.required' => 'Veuillez saisir un nom.',
            'name.unique' => 'Une catégorie avec ce nom existe déjà.',
        ]);

        $category->update($data);

        return new CategoryResource($category->loadCount('products'));
    }

    public function destroy(Category $category)
    {
        $count = $category->products()->count();

        if ($count > 0) {
            return response()->json([
                'message' => "Impossible de supprimer « {$category->name} » : {$count} produit(s) utilisent encore cette catégorie.",
            ], 422);
        }

        $category->delete();

        return response()->noContent();
    }
}
