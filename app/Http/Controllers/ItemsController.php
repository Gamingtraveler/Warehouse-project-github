<?php

namespace App\Http\Controllers;

use App\Models\Items;
use App\Models\Supplier;
use Illuminate\Http\Request;

class ItemsController extends Controller
{
    public function index()
    {
        $items = Items::with('supplier')->get();
        return view('Items.index', compact('items'));
    }

    public function create()
    {
        $suppliers = Supplier::all();
        return view('Items.create', compact('suppliers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'item_name'   => 'required|string|max:255',
            'quantity'    => 'required|integer|min:0',
            'supplier_id' => 'required|exists:suppliers,id',
            'entry_date'  => 'required|date',
        ]);

        Items::create([
            'name'        => $validated['item_name'],
            'quantity'    => $validated['quantity'],
            'supplier_id' => $validated['supplier_id'],
            'entry_date'  => $validated['entry_date'],
        ]);

        return redirect()->route('items.index')->with('success', 'Item created successfully.');
    }

    public function edit(string $id)
    {
        $item = Items::findOrFail($id);
        $suppliers = Supplier::all();
        return view('Items.edit', compact('item', 'suppliers'));
    }

    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'item_name'   => 'required|string|max:255',
            'quantity'    => 'required|integer|min:0',
            'supplier_id' => 'required|exists:suppliers,id',
            'entry_date'  => 'required|date',
        ]);

        $item = Items::findOrFail($id);
        $item->update([
            'name'        => $validated['item_name'],
            'quantity'    => $validated['quantity'],
            'supplier_id' => $validated['supplier_id'],
            'entry_date'  => $validated['entry_date'],
        ]);

        return redirect()->route('items.index')->with('success', 'Item updated successfully.');
    }

    public function destroy(string $id)
    {
        $item = Items::findOrFail($id);
        $item->delete();

        return redirect()->route('items.index')->with('success', 'Item deleted successfully.');
    }
}