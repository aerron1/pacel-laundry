<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Customer;

class OrderController extends Controller
{
    public function index()
{
    $customers = Customer::all();
    $orders = Order::with('customer')->get();
    $pendingOrders = Order::where('status', '!=', 'Done')->with('customer')->get();

    // point to the correct path
    return view('user.dashboard', compact('customers', 'orders', 'pendingOrders'));
}

    public function create()
    {
        $customers = Customer::all();
        return view('orders.create', compact('customers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'service' => 'required|string|max:255',
            'weight' => 'required|numeric|min:0.1',
        ]);

        $pricePerKg = 50; // flat rate
        $price = $request->weight * $pricePerKg;

        Order::create([
            'customer_id' => $request->customer_id,
            'service' => $request->service,
            'weight' => $request->weight,
            'price' => $price,
            'status' => 'Pending',
        ]);

       return redirect()->route('dashboard')->with('success', 'Order created successfully.');

    }

    public function show(Order $order)
    {
        return view('orders.show', compact('order'));
    }

    public function edit(Order $order)
    {
        $customers = Customer::all();
        return view('orders.edit', compact('order', 'customers'));
    }

    public function update(Request $request, Order $order)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'service' => 'required|string|max:255',
            'weight' => 'required|numeric|min:0.1',
            'status' => 'required|string',
        ]);

        $pricePerKg = 50;
        $price = $request->weight * $pricePerKg;

        $order->update([
            'customer_id' => $request->customer_id,
            'service' => $request->service,
            'weight' => $request->weight,
            'price' => $price,
            'status' => $request->status,
        ]);

        return redirect()->route('orders.index')->with('success', 'Order updated successfully!');
    }

    public function destroy(Order $order)
    {
        $order->delete();
        return redirect()->route('orders.index')->with('success', 'Order deleted successfully!');
    }
 public function markDone(Order $order)
{
    $order->update(['status' => 'Done']);
    return redirect()->back()->with('success', 'Order marked as Done!');
}
public function cancel(Order $order)
{
    $order->status = 'Cancelled';
    $order->save();

    return redirect()->back()->with('success', 'Order cancelled successfully.');
}


}
