<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Customer;

class DashboardController extends Controller
{
    public function index()
    {
        $totalOrders = Order::count();
        $totalCustomers = Customer::count();
        $pendingOrders = 0;
        $completedOrders = 0;
        $totalRevenue = Order::sum("total_price");

        $recentOrders = Order::with(["customer", "service"])
            ->latest()
            ->take(5)
            ->get();

        return view("admin.dashboard", compact(
            "totalOrders",
            "totalCustomers",
            "pendingOrders",
            "completedOrders",
            "totalRevenue",
            "recentOrders"
        ));
    }
}