<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $query = Supplier::query();
        if (request()->has('search')) {
            $search = request()->input('search');
            $query->where('name', 'like', "%{$search}%");
        }
        $suppliers = $query->get(); // dd($suppliers);//
        return view('suppliers.index', compact('suppliers'));    
        }

    /* Show the form for creating a new resource.*/
    public function create()
    {
        return view('suppliers.create')->with('success', 'Supplier created successfully.');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Supplier::create($request->all());
        return redirect('/suppliers')->with('success', 'Supplier created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Supplier $supplier)
    {
        $supplier->load('items');
        return view('suppliers.show', compact('supplier'))->with('success', 'Supplier updated successfully.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Supplier $supplier)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Supplier $supplier)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Supplier $supplier)
    {
    $supplier->delete();
    return redirect()->route('suppliers.index')->with('success', 'Supplier deleted successfully.');
    }
}
