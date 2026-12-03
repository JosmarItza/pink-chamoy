<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\Sale;
use Illuminate\Support\Facades\DB;

class viewDataReportesCtrl extends Controller
{
    public function index(Request $request)
    {
        $periodo = in_array($request->input('periodo'), ['d', 's', 'm']) ? $request->input('periodo') : 'd';

        $bloques = $this->bloques($periodo);
        $desde   = $bloques[0][0];
        $hasta   = end($bloques)[1];

        $ventas = Sale::where('paid_at', '>=', $desde)
            ->where('paid_at', '<', $hasta)
            ->get(['total', 'paid_at']);

        $serie = collect($bloques)->map(fn ($b) => [
            'label' => $b[2],
            'total' => (float) $ventas
                ->filter(fn ($s) => $s->paid_at >= $b[0] && $s->paid_at < $b[1])
                ->sum('total'),
        ])->values();

        $totalVenta     = (float) $ventas->sum('total');
        $transacciones  = $ventas->count();
        $ticketPromedio = $transacciones ? $totalVenta / $transacciones : 0;

        $porCategoria = DB::table('sales')
            ->join('order_items', 'order_items.order_id', '=', 'sales.order_id')
            ->join('products', 'products.id', '=', 'order_items.product_id')
            ->join('categories', 'categories.id', '=', 'products.category_id')
            ->where('sales.paid_at', '>=', $desde)
            ->where('sales.paid_at', '<', $hasta)
            ->select('categories.name', DB::raw('SUM(order_items.qty * order_items.unit_price) as total'))
            ->groupBy('categories.id', 'categories.name')
            ->orderByDesc('total')
            ->get();

        $porMetodoPago = DB::table('sales')
            ->join('catalog_values', 'catalog_values.id', '=', 'sales.payment_method_id')
            ->where('sales.paid_at', '>=', $desde)
            ->where('sales.paid_at', '<', $hasta)
            ->select('catalog_values.name', DB::raw('SUM(sales.total) as total'))
            ->groupBy('catalog_values.id', 'catalog_values.name')
            ->orderByDesc('total')
            ->get();

        return Inertia::render('Reportes/Index', [
            'periodo'        => $periodo,
            'serie'          => $serie,
            'totalVenta'     => $totalVenta,
            'transacciones'  => $transacciones,
            'ticketPromedio' => $ticketPromedio,
            'porCategoria'   => $porCategoria,
            'porMetodoPago'  => $porMetodoPago,
        ]);
    }

    private function bloques(string $periodo): array
    {
        $hoy = now()->startOfDay();
        $out = [];

        if ($periodo === 'd') {
            for ($i = 6; $i >= 0; $i--) {
                $a = $hoy->copy()->subDays($i);
                $out[] = [$a, $a->copy()->addDay(), $a->copy()->locale('es')->isoFormat('ddd D')];
            }
        } elseif ($periodo === 's') {
            for ($i = 3; $i >= 0; $i--) {
                $a = $hoy->copy()->subDays($i * 7 + 6);
                $out[] = [$a, $a->copy()->addDays(7), $a->copy()->locale('es')->isoFormat('D MMM')];
            }
        } else {
            for ($i = 5; $i >= 0; $i--) {
                $a = now()->startOfMonth()->subMonths($i);
                $out[] = [$a, $a->copy()->addMonth(), $a->copy()->locale('es')->isoFormat('MMM')];
            }
        }

        return $out;
    }
}