<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderItemExtra;
use App\Models\Product;
use App\Models\Extra;
use App\Models\CatalogValue;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderController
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
            'tipo' => ['required', 'string', 'in:local,llevar'],
            'items' => ['required', 'array', 'min:1'],

            'items.*.product_id' => ['required', 'integer', 'exists:products,id'],
            'items.*.size_id' => ['nullable', 'integer'],
            'items.*.flavor' => ['nullable', 'string'],
            'items.*.qty' => ['required', 'integer', 'min:1'],

            'items.*.extras' => ['nullable', 'array'],
            'items.*.extras.*.extra_id' => ['required', 'integer', 'exists:extras,id'],

            'customer' => ['nullable', 'string', 'max:255'],
        ]);

        return DB::transaction(function () use ($request, $validated) {
            $serviceType = CatalogValue::whereHas('catalog', function ($query) {
                $query->where('slug', 'order-service-type');
            })->where('slug', $validated['tipo'])->first();

            if (!$serviceType) {
                throw ValidationException::withMessages([
                    'tipo' => 'El tipo de servicio seleccionado no es válido.',
                ]);
            }

            $itemsPreparados = [];
            $totalPedido = 0;

            foreach ($validated['items'] as $itemData) {

                $product = Product::with('category.extras')->findOrFail($itemData['product_id']);

                if (!$product->active) {
                    throw ValidationException::withMessages([
                        'items' => "El producto {$product->name} no está disponible.",
                    ]);
                }

                $precioProducto = (float) $product->price;
                $extrasPreparados = [];
                $totalExtras = 0;

                foreach ($itemData['extras'] ?? [] as $extraData) {

                    $extra = Extra::findOrFail($extraData['extra_id']);

                    $perteneceCategoria = $product->category
                        && $product->category->extras->contains('id', $extra->id);

                    if (!$extra->active || !$perteneceCategoria) {
                        throw ValidationException::withMessages([
                            'items' => "El extra {$extra->name} no está disponible para {$product->name}.",
                        ]);
                    }

                    $precioExtra = (float) $extra->price;

                    $extrasPreparados[] = [
                        'extra_id' => $extra->id,
                        'name' => $extra->name,
                        'price' => $precioExtra,
                    ];

                    $totalExtras += $precioExtra;
                }

                $cantidad = (int) $itemData['qty'];

                $subtotal = ($precioProducto + $totalExtras) * $cantidad;

                $totalPedido += $subtotal;

                $itemsPreparados[] = [
                    'product' => $product,
                    'size_id' => $itemData['size_id'] ?? null,
                    'flavor' => $itemData['flavor'] ?? null,
                    'qty' => $cantidad,
                    'unit_price' => $precioProducto,
                    'extras' => $extrasPreparados,
                ];
            }

            $hora = now()->format('H:i:s');
            
            $order = Order::create([
                'turno_number' => null,
                'ordered_on' => $hora,
                'service_type_id' => $serviceType->id,
                'customer' => $request->user()->name,
                'status' => 'pendiente',
                'total' => $totalPedido,
                'user_id' => $request->user()->id,
            ]);

            $turnoNumber = 'T-' . str_pad($order->id, 3, '0', STR_PAD_LEFT);

            $order->update([
                'turno_number' => $turnoNumber,
            ]);

            foreach ($itemsPreparados as $itemData) {

                $orderItem = OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $itemData['product']->id,
                    'product_name' => $itemData['product']->name,
                    'size_id' => $itemData['size_id'],
                    'flavor' => $itemData['flavor'],
                    'qty' => $itemData['qty'],
                    'unit_price' => $itemData['unit_price'],
                ]);

                foreach ($itemData['extras'] as $extraData) {

                    OrderItemExtra::create([
                        'order_item_id' => $orderItem->id,
                        'extra_id' => $extraData['extra_id'],
                        'name' => $extraData['name'],
                        'price' => $extraData['price'],
                    ]);
                }
            }

            return redirect()->back()->with(
                'success',
                'Pedido registrado correctamente. Turno: ' . $turnoNumber
            );
        });
    }

    /**
     * Display the specified resource.
     */
    public function show(Order $order)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request)
    {
        $order = Order::find($request->order_id);
    
        if (!$order || $order->status !== 'pendiente') {
            return redirect()->back();
        }
    
        $order->update([
            'status' => 'cancelado',
        ]);
    
        return redirect()->back();
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Order $order)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Order $order)
    {
        //
    }
}