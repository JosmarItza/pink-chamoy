<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\Order;
use App\Models\CatalogValue;

class viewDataPedidosCtrl extends Controller
{
    public function index()
    {
        $orders = Order::with('items.size', 'serviceType')->get();
        $paymentMethod = CatalogValue::with('catalog')->whereHas('catalog', function ($query) {
            $query->where('name', 'Métodos de pago');
        })->get();
        return Inertia::render('Pedidos/Index', [
            'orders' => $orders,
            'paymentMethod' => $paymentMethod,
        ]);
    }
}
