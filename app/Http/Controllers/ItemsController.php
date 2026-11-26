<?php

namespace App\Http\Controllers;

use App\Models\Items;
use App\Models\Supplier;
use Illuminate\Http\Request;

class ItemsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $query = Items::query();
        if (request()->has('search')) {
            $search = request()->input('search');
            $query->where('name', 'like', "%{$search}%");
        }
        $items = $query->with('supplier')->get();
        $suppliers = Supplier::all();
        return view('Items.index', compact('items', 'suppliers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $suppliers = Supplier::all();
        return view('Items.create', compact('suppliers'))->with ('success', 'Item created successfully.');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'item_name' => 'required|string|max:255',
            'quantity' => 'required|integer|min:0',
            'entry_date' => 'required|date',
            'expiration_date' => 'nullable|date|after_or_equal:entry_date',
        ]);

        Items::create([
            'supplier_id' => $validated['supplier_id'],
            'name' => $validated['item_name'],
            'quantity' => $validated['quantity'],
            'entry_date' => $validated['entry_date'],
            'expiration_date' => $validated['expiration_date'] ?? null,
        ]);

        return redirect()->route('items.index')->with('success', 'Item created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Items $items)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Items $item)
    {
        $suppliers = Supplier::all();
        return view('Items.edit', compact('item', 'suppliers'))->with('success', 'Item updated successfully.');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Items $item)
    {
        $validated = $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'item_name' => 'required|string|max:255',
            'quantity' => 'required|integer|min:0',
            'entry_date' => 'required|date',
            'expiration_date' => 'nullable|date|after_or_equal:entry_date',
        ]);

        $item->update([
            'supplier_id' => $validated['supplier_id'],
            'name' => $validated['item_name'],
            'quantity' => $validated['quantity'],
            'entry_date' => $validated['entry_date'],
            'expiration_date' => $validated['expiration_date'] ?? null,
        ]);

        return redirect()->route('items.index')->with('success', 'Item updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Items $item)
    {
        $item->delete();
        return redirect('/items')->with('success', 'Item deleted successfully.');
    }
}