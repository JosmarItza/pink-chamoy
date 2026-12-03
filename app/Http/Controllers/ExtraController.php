<?php

namespace App\Http\Controllers;

use App\Models\Extra;
use App\Models\CategoryExtra;
use Illuminate\Support\Facades\DB;

use Illuminate\Http\Request;

class ExtraController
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
            'name' => ['required', 'string'],
            'price' => ['required', 'numeric'],
            'category_ids' => ['required', 'array'],
            'category_ids.*' => ['required', 'integer'],
        ]);

        DB::transaction(function () use ($validated) {

            $extra = Extra::create([
                'name' => $validated['name'],
                'price' => $validated['price'],
            ]);

            $relations = [];

            foreach ($validated['category_ids'] as $categoryId) {
                $relations[] = [
                    'extra_id' => $extra->id,
                    'category_id' => $categoryId,
                ];
            }

            DB::table('category_extra')->insert($relations);
        });
    }

    /**
     * Display the specified resource.
     */
    public function show(Extra $extra)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Extra $extra)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Extra $extra)
    {
        $validated = $request->validate([
            'name' => ['required'],
            'price' => ['required', 'numeric'],
            'category_ids' => ['required', 'array', 'min:1'],
            'category_ids.*' => ['required', 'integer'],
        ]);

        DB::transaction(function () use ($validated, $extra) {
            $extra->update([
                'name' => $validated['name'],
                'price' => $validated['price'],
            ]);

            $extra->categories()->sync($validated['category_ids']);
        });
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Extra $extra)
    {
        DB::transaction(function () use ($extra) {

            DB::table('category_extra')->where('extra_id', $extra->id)->delete();
            $extra->forceDelete();
        });
    }
}
