<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Order;
use App\Models\Ingredient;
use App\Models\Sale;

class viewDataHomeCtrl extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $orderPendiente = Order::with('serviceType', 'items')
            ->where('status', 'pendiente')
            ->get();

        $ingredientLow = Ingredient::with('unit:id,name')
            ->whereColumn('stock', '<=', 'min_stock')
            ->orderBy('name')
            ->get(['id', 'name', 'unit_id', 'stock', 'min_stock']);

        $masVendidos = DB::table('order_items')
            ->join('sales', 'sales.order_id', '=', 'order_items.order_id')
            ->where('sales.paid_at', '>=', now()->subDays(7))
            ->select('order_items.product_name as name', DB::raw('SUM(order_items.qty) as qty'))
            ->groupBy('order_items.product_name')
            ->orderByDesc('qty')
            ->orderBy('name')
            ->limit(5)
            ->get();

        $resumenHoy = Sale::whereBetween('paid_at', [today()->startOfDay(), today()->endOfDay()])
            ->selectRaw('COALESCE(SUM(total), 0) as total, COUNT(*) as cantidad')
            ->first();

        $ventasHoy         = (float) $resumenHoy->total;
        $ventasRegistradas = (int) $resumenHoy->cantidad;
        $ticketPromedio    = $ventasRegistradas > 0 ? $ventasHoy / $ventasRegistradas : 0;

        return Inertia::render('Home/Index', [
            'user'              => $user,
            'orderPendiente'    => $orderPendiente,
            'ingredientLow'     => $ingredientLow,
            'masVendidos'       => $masVendidos,
            'ventasHoy'         => $ventasHoy,
            'ventasRegistradas' => $ventasRegistradas,
            'ticketPromedio'    => $ticketPromedio,
        ]);
    }
}