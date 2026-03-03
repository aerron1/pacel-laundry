<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Order;
use App\Models\Customer;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Stats
        $totalCustomers = Customer::count();
        $totalOrders = Order::count();
        $totalWeight = Order::sum('weight');
        $totalCompletedOrders = Order::where('status', 'Done')->count();
        $totalSalesToday = Order::where('status', 'Done')
            ->whereDate('created_at', Carbon::today())
            ->sum('price');

        // Data for tables
        $customers = Customer::all(); // 👈 all customers
        $orders = Order::with('customer')->latest()->get(); // 👈 all orders with relation
        $pendingOrders = Order::where('status', 'Pending')
            ->with('customer')
            ->get(); // 👈 pending only for task section

        // ✅ Calendar data (used in your "View Orders per Date" modal)
        $calendarOrders = Order::with('customer')->get();

        // Admin vs User dashboards
        if (Auth::user()->role === 'admin') {
            return view('admin.dashboard', compact(
                'totalCustomers',
                'totalOrders',
                'totalWeight',
                'totalCompletedOrders',
                'totalSalesToday',
                'customers',
                'orders',
                'pendingOrders',
                'calendarOrders' // ✅ pass it here
            ));
        }

        return view('user.dashboard', compact(
            'totalCustomers',
            'totalOrders',
            'totalWeight',
            'totalCompletedOrders',
            'totalSalesToday',
            'customers',
            'orders',
            'pendingOrders',
            'calendarOrders' // ✅ and here too
        ));
    }
}
