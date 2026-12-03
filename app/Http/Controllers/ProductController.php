<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Catalog;
use App\Models\CatalogValue;
use App\Models\ProductFlavor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductController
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
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'category_id' => 'required',
            'price' => 'required|numeric',
            'flavors' => 'required',
            'has_sizes' => 'required|boolean',
        ]);

        DB::transaction(function () use ($validated) {

            $product = Product::create([
                'name' => $validated['name'],
                'category_id' => $validated['category_id'],
                'price' => $validated['price'],
                'has_sizes' => $validated['has_sizes'],
            ]);

            $flavors = collect(explode(',', $validated['flavors'] ?? ''))->map(fn ($flavor) => trim($flavor))->filter()->unique(fn ($flavor) => Str::lower($flavor))->values();

            $flavorCatalog = Catalog::where('slug', 'sabores')->firstOrFail();

            $flavorIds = [];

            foreach ($flavors as $flavor) {

                $slug = Str::slug($flavor);

                $catalogValue = CatalogValue::firstOrCreate(
                    ['catalog_id' => $flavorCatalog->id, 'slug' => $slug,],
                    ['name' => $flavor,]
                );

                $flavorIds[] = $catalogValue->id;
            }

                foreach ($flavorIds as $flavorId) {
                    ProductFlavor::firstOrCreate([
                        'product_id' => $product->id,
                        'flavor_id' => $flavorId,
                    ]);
                }
        });

        return redirect()->back()->with('success', 'Producto registrado correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        $product->update([
            'active' => !$product->active,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => ['required'],
            'category_id' => ['required'],
            'price' => ['required', 'numeric'],
            'has_sizes' => ['required'],
            'flavors' => ['nullable', 'array'],
        ]);

        DB::transaction(function () use ($validated, $product) {
            $product->update([
                'name' => $validated['name'],
                'category_id' => $validated['category_id'],
                'price' => $validated['price'],
                'has_sizes' => $validated['has_sizes'],
            ]);

            $flavorCatalog = Catalog::where('slug', 'sabores')->firstOrFail();

            $flavorIds = [];

            foreach ($validated['flavors'] ?? [] as $flavor) {

                if (is_numeric($flavor)) {

                    $existingFlavor = CatalogValue::where('catalog_id', $flavorCatalog->id)->where('id', $flavor)->first();

                    if (!$existingFlavor) {
                        throw new \Illuminate\Validation\ValidationException(   
                            validator([], [])
                        );
                    }

                    $flavorIds[] = $existingFlavor->id;

                    continue;
                }

                $name = trim($flavor);

                if ($name === '') {
                    continue;
                }

                $slug = Str::slug($name);

                $newFlavor = CatalogValue::firstOrCreate(
                    ['catalog_id' => $flavorCatalog->id, 'slug' => $slug,],
                    ['name' => $name,]
                );

                $flavorIds[] = $newFlavor->id;
            }
            $product->flavors()->sync(array_unique($flavorIds));
        });
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        $product->delete();
    }
}
