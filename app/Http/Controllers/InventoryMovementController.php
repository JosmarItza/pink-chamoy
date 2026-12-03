<?php

namespace App\Http\Controllers;

use App\Models\InventoryMovement;
use App\Models\Ingredient;
use Illuminate\Http\Request;
use App\Enums\MovementType;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class InventoryMovementController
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
            'ingredient_id' => 'required|integer|exists:ingredients,id',
            'type' => 'required|in:entrada,salida,merma',
            'quantity' => 'required|numeric|min:0',
        ]);

        DB::transaction(function () use ($validated) {

            $ingredient = Ingredient::whereKey($validated['ingredient_id'])->lockForUpdate()->firstOrFail();

            $quantity = (float) $validated['quantity'];
            $previousStock = (float) $ingredient->stock;

            switch ($validated['type']) {

                case 'entrada':
                    if ($quantity <= 0) {
                        throw ValidationException::withMessages([
                            'quantity' => 'La cantidad debe ser mayor a cero.',
                        ]);
                    }

                    $ingredient->stock = $previousStock + $quantity;
                    $movementType = MovementType::Entrada;
                    $movementQuantity = $quantity;
                    break;

                case 'salida':
                    if ($quantity <= 0) {
                        throw ValidationException::withMessages([
                            'quantity' => 'La cantidad debe ser mayor a cero.',
                        ]);
                    }

                    if ($quantity > $previousStock) {
                        throw ValidationException::withMessages([
                            'quantity' => 'No hay suficiente existencia para realizar esta salida.',
                        ]);
                    }

                    $ingredient->stock = $previousStock - $quantity;
                    $movementType = MovementType::Salida;
                    $movementQuantity = $quantity;
                    break;

                case 'merma':
                    if ($quantity > $previousStock) {
                        throw ValidationException::withMessages([
                            'quantity' => 'La existencia restante no puede superar el stock actual.',
                        ]);
                    }

                    $ingredient->stock = $quantity;
                    $movementType = MovementType::Merma;
                    $movementQuantity = $previousStock - $quantity;
                    break;
            }

            $ingredient->save();

            InventoryMovement::create([
                'ingredient_id' => $ingredient->id,
                'type' => $movementType,
                'qty' => $movementQuantity,
                'sale_id' => null,
                'user_id' => auth()->id(),
            ]);
        });

        return redirect()->back()->with(
            'success',
            'Movimiento de inventario registrado correctamente.'
        );
    }

    /**
     * Display the specified resource.
     */
    public function show(InventoryMovement $inventoryMovement)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(InventoryMovement $inventoryMovement)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, InventoryMovement $inventoryMovement)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(InventoryMovement $inventoryMovement)
    {
        //
    }
}
