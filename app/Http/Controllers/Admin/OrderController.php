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
    private array $statuses = [
        'Pending',
        'Diproses',
        'Sedang Dijahit',
        'Pemeriksaan',
        'Siap Dikirim',
        'Dikirim',
        'Pesanan Sampai',
        'Selesai',
        'Dibatalkan',
    ];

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
            'statusLogs.user',
        ]);

        $statuses = $this->statuses;

        return view('admin.orders.show', compact(
            'order',
            'statuses'
        ));
    }

    // UPDATE STATUS PESANAN
    public function update(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => [
                'required',
                'string',
                Rule::in($this->statuses),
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

        if ($order->status === 'Dibatalkan') {
            return back()->with('error', 'Pesanan yang sudah dibatalkan tidak dapat diubah.');
        }

        $newStatus = $validated['status'];

        // Pesanan harus lunas sebelum mulai diproses.
        $processingStatuses = [
            'Diproses',
            'Sedang Dijahit',
            'Pemeriksaan',
            'Siap Dikirim',
            'Dikirim',
            'Pesanan Sampai',
            'Selesai',
        ];

        if (
            in_array($newStatus, $processingStatuses, true)
            && $order->payment_status !== 'paid'
        ) {
            return back()->with(
                'error',
                'Pesanan belum dapat diproses karena pembayaran belum diverifikasi.'
            );
        }

        $trackingNumber = $validated['tracking_number']
            ?? $order->tracking_number;

        // Nomor resi wajib tersedia saat pesanan dikirim.
        if (
            $newStatus === 'Dikirim'
            && $order->fulfillment_type === 'delivery'
            && empty($trackingNumber)
        ) {
            return back()->with(
                'error',
                'Masukkan nomor resi sebelum mengubah status menjadi Dikirim.'
            );
        }

        DB::transaction(function () use (
            $validated,
            $order,
            $newStatus,
            $trackingNumber
        ) {
            $lockedOrder = Order::whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            $previousStatus = $lockedOrder->status;

            $lockedOrder->status = $newStatus;
            $lockedOrder->tracking_number = $trackingNumber;
            $lockedOrder->save();

            $note = trim($validated['note'] ?? '');

            if ($previousStatus !== $newStatus || $note !== '') {
                OrderStatusLog::create([
                    'order_id' => $lockedOrder->id,
                    'user_id' => auth()->id(),
                    'status' => $newStatus,
                    'note' => $note !== ''
                        ? $note
                        : 'Status pesanan diperbarui menjadi ' . $newStatus . '.',
                ]);
            }
        });

        return redirect()
            ->route('admin.orders.show', $order)
            ->with('success', 'Status pesanan berhasil diperbarui.');
    }
}
