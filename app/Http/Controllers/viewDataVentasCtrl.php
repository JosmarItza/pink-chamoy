<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\Sale;

class viewDataVentasCtrl extends Controller
{
    public function index()
    {
        $sales = Sale::with('order.items.size', 'paymentMethod', 'order.serviceType', 'user')->get();
        return Inertia::render('Ventas/Index', [
            'sales' => $sales,
        ]);
    }
}
