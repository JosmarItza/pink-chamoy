<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\CatalogValue;
use App\Models\Catalogs;
use App\Models\Ingredient;
use App\Models\Product;
use App\Models\InventoryMovement;

class viewDataInventoryCtrl extends Controller
{
    public function index()
    {
        $units = CatalogValue::with('catalog')->whereHas('catalog', function ($query) {
            $query->where('name', 'Unidades');
        })->get();
        $ingredients = Ingredient::with('unit')->get();
        $inventoryMovement = InventoryMovement::with('ingredient', 'ingredient.unit', 'user')->get();
        $products = Product::with('ingredients')->orderBy('name')->get(['id', 'name']);

        return Inertia::render('Inventario/Index', [
            'units' => $units,
            'ingredients' => $ingredients,
            'inventoryMovement' => $inventoryMovement,
            'products' => $products,
        ]);
    }
}
