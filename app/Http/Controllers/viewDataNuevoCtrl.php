<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Size;
use Inertia\Inertia;

class viewDataNuevoCtrl extends Controller
{
    public function index()
    {
        $products = Product::with('category.extras', 'flavors', 'ingredients:id,name,stock,min_stock',)->get();
        $sizes = Size::orderBy('id')->get(['id', 'name', 'price_delta', 'factor']);
        return Inertia::render('Nuevo/Index', [
            'products' => $products,
            'sizes' => $sizes,
        ]);
    }
}
