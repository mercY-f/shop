<?php

namespace Webprog\Shop\Http\Controllers;

use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Webprog\Shop\Models\Supplier;

class SupplierController extends Controller
{
    public function index()
    {
        $suppliers = Supplier::paginate(15);
        return view('shop::suppliers.index', compact('suppliers'));
    }

    public function create()
    {
        return view('shop::suppliers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:shop_suppliers,email',
            'phone' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:255',
            'country' => 'nullable|string|max:255',
        ]);

        Supplier::create($validated);
        return redirect()->route('shop.suppliers.index')->with('success', 'Supplier created successfully.');
    }

    public function show(Supplier $supplier)
    {
        $supplier->load('products');
        return view('shop::suppliers.show', compact('supplier'));
    }

    public function edit(Supplier $supplier)
    {
        return view('shop::suppliers.edit', compact('supplier'));
    }

    public function update(Request $request, Supplier $supplier)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:shop_suppliers,email,' . $supplier->id,
            'phone' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:255',
            'country' => 'nullable|string|max:255',
        ]);

        $supplier->update($validated);
        return redirect()->route('shop.suppliers.index')->with('success', 'Supplier updated successfully.');
    }

    public function destroy(Supplier $supplier)
    {
        $supplier->delete();
        return redirect()->route('shop.suppliers.index')->with('success', 'Supplier deleted successfully.');
    }
}
