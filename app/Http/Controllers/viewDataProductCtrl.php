<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\Product;
use App\Models\Category;
use App\Models\Extra;

class viewDataProductCtrl extends Controller
{
    public function index()
    {
        $category = Category::all();
        $product = Product::with('flavors')->get();
        $extras = Extra::with('categories')->get();

        return Inertia::render('Productos/Index', [
            'category' => $category,
            'product' => $product,
            'extras' => $extras,
        ]);
    }
}
