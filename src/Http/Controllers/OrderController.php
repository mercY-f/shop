<?php

namespace Webprog\Shop\Http\Controllers;

use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Webprog\Shop\Models\Order;
use Webprog\Shop\Models\Customer;
use Webprog\Shop\Models\Warehouse;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with(['customer', 'warehouse'])->paginate(15);
        return view('shop::orders.index', compact('orders'));
    }

    public function create()
    {
        $customers = Customer::all();
        $warehouses = Warehouse::all();
        return view('shop::orders.create', compact('customers', 'warehouses'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:shop_customers,id',
            'warehouse_id' => 'nullable|exists:shop_warehouses,id',
            'status' => 'required|in:pending,processing,shipped,delivered,cancelled',
            'total_amount' => 'required|numeric|min:0',
            'delivery_cost' => 'required|numeric|min:0',
            'currency' => 'required|string|size:3',
            'from_lat' => 'nullable|numeric|between:-90,90',
            'from_lng' => 'nullable|numeric|between:-180,180',
            'to_lat' => 'nullable|numeric|between:-90,90',
            'to_lng' => 'nullable|numeric|between:-180,180',
            'notes' => 'nullable|string',
        ]);

        Order::create($validated);
        return redirect()->route('shop.orders.index')->with('success', 'Order created successfully.');
    }

    public function show(Order $order)
    {
        $order->load(['customer', 'warehouse', 'items.product']);
        return view('shop::orders.show', compact('order'));
    }

    public function edit(Order $order)
    {
        $customers = Customer::all();
        $warehouses = Warehouse::all();
        return view('shop::orders.edit', compact('order', 'customers', 'warehouses'));
    }

    public function update(Request $request, Order $order)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:shop_customers,id',
            'warehouse_id' => 'nullable|exists:shop_warehouses,id',
            'status' => 'required|in:pending,processing,shipped,delivered,cancelled',
            'total_amount' => 'required|numeric|min:0',
            'delivery_cost' => 'required|numeric|min:0',
            'currency' => 'required|string|size:3',
            'from_lat' => 'nullable|numeric|between:-90,90',
            'from_lng' => 'nullable|numeric|between:-180,180',
            'to_lat' => 'nullable|numeric|between:-90,90',
            'to_lng' => 'nullable|numeric|between:-180,180',
            'notes' => 'nullable|string',
        ]);

        $order->update($validated);
        return redirect()->route('shop.orders.index')->with('success', 'Order updated successfully.');
    }

    public function destroy(Order $order)
    {
        $order->delete();
        return redirect()->route('shop.orders.index')->with('success', 'Order deleted successfully.');
    }
}
