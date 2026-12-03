<?php

namespace App\Http\Controllers;

use App\Models\Ingredient;
use Illuminate\Http\Request;
use App\Models\Product;

class IngredientController
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */

    public function storeReceta(Request $request)
    {
        $data = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'recipe' => ['array'],
            'recipe.*.ingredient_id' => ['required', 'distinct', 'exists:ingredients,id'],
            'recipe.*.qty' => ['required', 'numeric', 'gt:0'],
        ]);

        $product = Product::findOrFail($data['product_id']);

        $product->ingredients()->sync(collect($data['recipe'] ?? [])->mapWithKeys(fn ($r) => [$r['ingredient_id'] => ['qty' => $r['qty']]])->all());

        return back();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string'],
            'unit_id' => ['required'],
            'stock' => ['required', 'numeric', 'min:0'],
            'min_stock' => ['required', 'numeric', 'min:0'],
        ]);

        Ingredient::create([
            'name' => $validated['name'],
            'unit_id' => $validated['unit_id'],
            'stock' => $validated['stock'],
            'min_stock' => $validated['min_stock'],
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Ingredient $ingredient)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Ingredient $ingredient)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Ingredient $ingredient)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Ingredient $ingredient)
    {
        //
    }
}
