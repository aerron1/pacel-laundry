<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\Order;
use App\Models\User;

class AdminController extends Controller
{
    public function index()
    {
        // ---------- TOTAL EARNINGS ----------
        $totalEarnings = 0;
        $annualEarnings = 0;

        if (Schema::hasColumn('orders', 'total_price')) {
            $totalEarnings = Order::sum('total_price');
            $annualEarnings = Order::whereYear('created_at', Carbon::now()->year)->sum('total_price');
        } elseif (Schema::hasColumn('orders', 'amount')) {
            $totalEarnings = Order::sum('amount');
            $annualEarnings = Order::whereYear('created_at', Carbon::now()->year)->sum('amount');
        } elseif (Schema::hasColumn('orders', 'price') && Schema::hasColumn('orders', 'quantity')) {
            $totalEarnings = Order::select(DB::raw('SUM(price * quantity) as s'))->pluck('s')->first() ?? 0;
            $annualEarnings = Order::whereYear('created_at', Carbon::now()->year)
                ->select(DB::raw('SUM(price * quantity) as s'))->pluck('s')->first() ?? 0;
        } elseif (Schema::hasColumn('orders', 'price')) {
            $totalEarnings = Order::sum('price');
            $annualEarnings = Order::whereYear('created_at', Carbon::now()->year)->sum('price');
        }

        // ---------- TOTAL & COMPLETED ORDERS ----------
        $totalOrders = Schema::hasTable('orders') ? Order::count() : 0;

        if (Schema::hasColumn('orders', 'status')) {
            $completedOrders = Order::where('status', 'completed')->count();
        } elseif (Schema::hasColumn('orders', 'is_completed')) {
            $completedOrders = Order::where('is_completed', 1)->count();
        } else {
            $completedOrders = 0;
        }

        // ---------- TOTAL CUSTOMERS ----------
        if (Schema::hasColumn('orders', 'user_id')) {
            $totalCustomers = Order::distinct('user_id')->count('user_id');
        } elseif (Schema::hasColumn('orders', 'customer_email')) {
            $totalCustomers = Order::distinct('customer_email')->count('customer_email');
        } elseif (Schema::hasColumn('orders', 'customer_name')) {
            $totalCustomers = Order::distinct('customer_name')->count('customer_name');
        } else {
            if (Schema::hasColumn('users', 'role')) {
                $totalCustomers = User::where('role', 'customer')->count();
            } else {
                $totalCustomers = User::count();
            }
        }

        // ---------- EARNINGS OVERVIEW (Chart) ----------
        if (Schema::hasColumn('orders', 'total_price')) {
            $earningsOverview = Order::select(
                DB::raw('MONTH(created_at) as month'),
                DB::raw('SUM(total_price) as total')
            )->groupBy('month')->orderBy('month')->pluck('total', 'month');
        } elseif (Schema::hasColumn('orders', 'amount')) {
            $earningsOverview = Order::select(
                DB::raw('MONTH(created_at) as month'),
                DB::raw('SUM(amount) as total')
            )->groupBy('month')->orderBy('month')->pluck('total', 'month');
        } elseif (Schema::hasColumn('orders', 'price') && Schema::hasColumn('orders', 'quantity')) {
            $earningsOverview = Order::select(
                DB::raw('MONTH(created_at) as month'),
                DB::raw('SUM(price * quantity) as total')
            )->groupBy('month')->orderBy('month')->pluck('total', 'month');
        } elseif (Schema::hasColumn('orders', 'price')) {
            $earningsOverview = Order::select(
                DB::raw('MONTH(created_at) as month'),
                DB::raw('SUM(price) as total')
            )->groupBy('month')->orderBy('month')->pluck('total', 'month');
        } else {
            $earningsOverview = collect(); // empty if no earnings column
        }

        // Build chart data for 12 months (Jan–Dec)
        $chartData = [];
        for ($i = 1; $i <= 12; $i++) {
            $chartData[] = $earningsOverview[$i] ?? 0;
        }

        // ---------- RETURN TO VIEW ----------
        return view('admin.dashboard', compact(
            'totalEarnings',
            'annualEarnings',
            'completedOrders',
            'totalCustomers',
            'totalOrders',
            'chartData'
        ));
    }
}
