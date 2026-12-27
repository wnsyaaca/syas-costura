<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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
        if ($request->status === 'waiting_verification') {
            $baseQuery->where('payment_status', 'unpaid')
                ->whereNotNull('payment_proof_path');
        } elseif ($request->status === 'unpaid') {
            $baseQuery->where('payment_status', 'unpaid')
                ->whereNull('payment_proof_path');
        } elseif (in_array($request->status, ['paid', 'expired'], true)) {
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

        // Ringkasan transaksi
        $totalTransactions = Order::count();

        $totalValue = Order::sum('total_price');

        $unpaidCount = Order::where('payment_status', 'unpaid')
            ->whereNull('payment_proof_path')
            ->count();

        $waitingVerificationCount = Order::where('payment_status', 'unpaid')
            ->whereNotNull('payment_proof_path')
            ->count();

        $paidCount = Order::where('payment_status', 'paid')->count();

        $expiredCount = Order::where('payment_status', 'expired')->count();

        // Hanya pembayaran yang sudah diverifikasi dihitung sebagai uang diterima.
        $totalReceived = Order::where('payment_status', 'paid')
            ->sum('total_price');

        return view('admin.payments.index', compact(
            'orders',
            'totalTransactions',
            'totalValue',
            'unpaidCount',
            'waitingVerificationCount',
            'paidCount',
            'expiredCount',
            'totalReceived'
        ));
    }

    public function verify(Order $order)
    {
        if ($order->payment_status === 'paid') {
            return back()->with('error', 'Pembayaran pesanan ini sudah diverifikasi.');
        }

        if ($order->status === 'Dibatalkan') {
            return back()->with('error', 'Pesanan yang sudah dibatalkan tidak dapat diverifikasi.');
        }

        if (!$order->payment_proof_path) {
            return back()->with('error', 'Pelanggan belum mengunggah bukti pembayaran.');
        }

        DB::transaction(function () use ($order) {
            $lockedOrder = Order::whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedOrder->payment_status === 'paid') {
                return;
            }

            if (
                $lockedOrder->status === 'Dibatalkan'
                || !$lockedOrder->payment_proof_path
            ) {
                return;
            }

            $lockedOrder->update([
                'payment_status' => 'paid',
                'payment_type' => 'full',
                'dp_amount' => $lockedOrder->total_price,
                'remaining_amount' => 0,
                'paid_at' => now(),
            ]);
        });

        $order->refresh();

        if ($order->payment_status !== 'paid') {
            return back()->with('error', 'Pembayaran belum dapat diverifikasi. Periksa kembali pesanan.');
        }

        return redirect()
            ->route('admin.payments.index')
            ->with('success', 'Pembayaran pesanan ' . $order->code . ' berhasil diverifikasi.');
    }
}
