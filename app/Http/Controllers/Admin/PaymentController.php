<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $baseQuery = Order::query();

        // Pencarian kode pesanan atau nama pelanggan
        if ($request->filled('q')) {
            $keyword = $request->q;

            $baseQuery->where(function ($query) use ($keyword) {
                $query->where('code', 'like', "%{$keyword}%")
                    ->orWhereHas('customer.user', function ($customerQuery) use ($keyword) {
                        $customerQuery->where('name', 'like', "%{$keyword}%");
                    });
            });
        }

        // Filter status pembayaran
        if ($request->filled('status')) {
            $baseQuery->where('payment_status', $request->status);
        }

        $orders = (clone $baseQuery)
            ->with([
                'customer.user',
                'service',
                'orderItems',
            ])
            ->latest()
            ->paginate(10)
            ->withQueryString();

        // Ringkasan seluruh transaksi
        $totalTransactions = Order::count();

        $totalValue = Order::sum('total_price');

        $unpaidCount = Order::where('payment_status', 'unpaid')->count();

        $dpPaidCount = Order::where('payment_status', 'dp_paid')->count();

        $paidCount = Order::where('payment_status', 'paid')->count();

        $expiredCount = Order::where('payment_status', 'expired')->count();

        $totalReceived = Order::whereIn('payment_status', ['dp_paid', 'paid'])
            ->sum('dp_amount');

        return view('admin.payments.index', compact(
            'orders',
            'totalTransactions',
            'totalValue',
            'unpaidCount',
            'dpPaidCount',
            'paidCount',
            'expiredCount',
            'totalReceived'
        ));
    }
}
