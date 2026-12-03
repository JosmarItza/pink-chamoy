<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\Order;
use App\Models\Ingredient;
use App\Models\InventoryMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SaleController
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'order_id' => ['required', 'integer', 'exists:orders,id'],
            'payment_method_id' => ['required', 'integer'],
            'total' => ['required', 'numeric', 'min:0'],
            'received' => ['required', 'numeric', 'min:0'],
        ]);
    
        $resultado = DB::transaction(function () use ($validated) {
    
            $order = Order::query()->lockForUpdate()->findOrFail($validated['order_id']);
    
            if ($order->status !== 'pendiente') {
                return [
                    'success' => false,
                    'errors' => ['Este pedido ya no está pendiente de pago.'],
                ];
            }
    
            if (Sale::where('order_id', $order->id)->exists()) {
                return [
                    'success' => false,
                    'errors' => ['Este pedido ya tiene una venta registrada.'],
                ];
            }
    
            $order->load(['items.product.ingredients', 'items.size']);
    
            $consumos = [];
    
            foreach ($order->items as $item) {
    
                if (!$item->product) {
                    return [
                        'success' => false,
                        'errors' => ["No se encontró el producto {$item->product_name}."],
                    ];
                }
    
                $factor = (float) ($item->size?->factor ?? 1);
                $cantidadVendida = (int) $item->qty;
    
                foreach ($item->product->ingredients as $ingredient) {
    
                    $cantidad = (float) $ingredient->pivot->qty * $cantidadVendida * $factor;
    
                    $consumos[$ingredient->id] = ($consumos[$ingredient->id] ?? 0) + $cantidad;
                }
            }
    
            foreach ($consumos as $ingredientId => $cantidad) {
                $consumos[$ingredientId] = round($cantidad, 3);
            }
    
            $ingredients = Ingredient::query()->whereIn('id', array_keys($consumos))->orderBy('id')->lockForUpdate()->get()->keyBy('id');
    
            $errores = [];
    
            foreach ($consumos as $ingredientId => $cantidad) {
    
                $ingredient = $ingredients->get($ingredientId);
    
                if (!$ingredient) {
                    $errores[] = 'No se encontró un ingrediente de la receta.';
                    continue;
                }
    
                if ((float) $ingredient->stock < $cantidad) {
                    $faltante = round($cantidad - (float) $ingredient->stock, 3);
                    $errores[] = "{$ingredient->name}: necesitas {$cantidad}, pero solamente hay {$ingredient->stock}. Faltan {$faltante}.";
                }
            }
    
            if (!empty($errores)) {
                return [
                    'success' => false,
                    'errors' => $errores,
                ];
            }
    
            $sale = Sale::create([
                'order_id' => $order->id,
                'payment_method_id' => $validated['payment_method_id'],
                'total' => $validated['total'],
                'received' => $validated['received'],
                'user_id' => Auth::id(),
                'paid_at' => now(),
            ]);
    
            foreach ($consumos as $ingredientId => $cantidad) {
    
                $ingredient = $ingredients->get($ingredientId);
    
                $ingredient->stock = round((float) $ingredient->stock - $cantidad, 3);
                $ingredient->save();
    
                InventoryMovement::create([
                    'ingredient_id' => $ingredientId,
                    'type' => 'salida',
                    'qty' => $cantidad,
                    'sale_id' => $sale->id,
                    'user_id' => Auth::id(),
                ]);
            }
    
            $order->update(['status' => 'pagado']);
    
            return [
                'success' => true,
                'sale' => $sale,
            ];
        });
    
        if (!$resultado['success']) {
            return back()->withErrors([
                'inventory' => $resultado['errors'],
            ]);
        }
    
        $sale = $resultado['sale'];
    
        $sale->load(['order.items.size', 'order.serviceType', 'paymentMethod', 'user']);
    
        return back()->with('ticket', $sale);
    }

    /**
     * Display the specified resource.
     */
    public function show(Sale $sale)
    {
        
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Sale $sale)
    {
        
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Sale $sale)
    {
        
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Sale $sale)
    {
        
    }
}
