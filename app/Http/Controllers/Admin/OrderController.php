<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderStatusLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    // DAFTAR PESANAN
    public function index(Request $request)
    {
        $query = Order::with([
            'customer.user',
            'service',
            'orderItems',
        ])->latest();

        if ($request->filled('q')) {
            $keyword = $request->q;

            $query->where(function ($q) use ($keyword) {
                $q->where('code', 'like', "%{$keyword}%")
                    ->orWhereHas('customer.user', function ($customerQuery) use ($keyword) {
                        $customerQuery->where('name', 'like', "%{$keyword}%");
                    });
            });
        }

        $orders = $query->paginate(10)->withQueryString();

        return view('admin.orders.index', compact('orders'));
    }

    // DETAIL PESANAN
    public function show(Order $order)
    {
        $order->load([
            'customer.user',
            'service',
            'orderItems',
            'shippingAddress',
            'statusLogs',
        ]);

        $statuses = [
            'Pending',
            'Diproses',
            'Sedang Dijahit',
            'Pemeriksaan',
            'Siap Dikirim',
            'Dikirim',
            'Selesai',
            'Dibatalkan',
        ];

        $paymentStatuses = [
            'unpaid',
            'dp_paid',
            'paid',
            'expired',
        ];

        return view('admin.orders.show', compact(
            'order',
            'statuses',
            'paymentStatuses'
        ));
    }

    // UPDATE STATUS PESANAN DAN PEMBAYARAN
    public function update(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => [
                'required',
                'string',
                Rule::in([
                    'Pending',
                    'Diproses',
                    'Sedang Dijahit',
                    'Pemeriksaan',
                    'Siap Dikirim',
                    'Dikirim',
                    'Selesai',
                    'Dibatalkan',
                ]),
            ],

            'payment_status' => [
                'required',
                Rule::in([
                    'unpaid',
                    'dp_paid',
                    'paid',
                    'expired',
                ]),
            ],

            'tracking_number' => [
                'nullable',
                'string',
                'max:255',
            ],

            'note' => [
                'nullable',
                'string',
                'max:2000',
            ],
        ]);

        DB::transaction(function () use ($validated, $order) {

            $order->status = $validated['status'];
            $order->payment_status = $validated['payment_status'];
            $order->tracking_number = $validated['tracking_number'] ?? null;

            // Catat waktu pembayaran pertama kali terkonfirmasi.
            if (
                in_array($validated['payment_status'], ['dp_paid', 'paid'])
                && !$order->paid_at
            ) {
                $order->paid_at = now();
            }

            $order->save();

            // Simpan riwayat perubahan admin.
            OrderStatusLog::create([
                'order_id' => $order->id,
                'user_id' => auth()->id(),
                'status' => $order->status,
                'note' => $validated['note'] ?? 'Pembaruan pesanan oleh admin.',
            ]);
        });

        return redirect()
            ->route('admin.orders.show', $order)
            ->with('success', 'Pesanan berhasil diperbarui.');
    }
}
