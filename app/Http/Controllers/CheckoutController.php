<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    /**
     * Halaman utama checkout.
     */
    public function index(Request $request)
    {
        $orders = Order::with([
            'customer',
            'service',
            'fabric',
            'size',
            'bookings',
            'shippingAddress',
        ])
        ->whereHas('customer', function ($query) use ($request) {
            $query->where('user_id', $request->user()->id);
        })
        ->latest()
        ->get();

        return view('checkout.index', compact('orders'));
    }

    /**
     * Detail checkout berdasarkan kode pesanan.
     */
    public function show(Request $request, string $code)
    {
        $order = Order::with([
            'customer',
            'service',
            'fabric',
            'size',
            'bookings',
            'shippingAddress',
        ])
        ->where('code', $code)
        ->whereHas('customer', function ($query) use ($request) {
            $query->where('user_id', $request->user()->id);
        })
        ->firstOrFail();

        return view('checkout.show', compact('order'));
    }

    /**
     * Upload bukti pembayaran oleh pelanggan.
     */
    public function uploadPaymentProof(Request $request, string $code)
    {
        $order = Order::where('code', $code)
            ->whereHas('customer', function ($query) use ($request) {
                $query->where('user_id', $request->user()->id);
            })
            ->firstOrFail();

        if ($order->payment_status === 'paid') {
            return back()->with('error', 'Pembayaran pesanan ini sudah diverifikasi.');
        }

        if (strtolower($order->status ?? '') === 'dibatalkan') {
            return back()->with('error', 'Pesanan yang sudah dibatalkan tidak dapat menerima bukti pembayaran.');
        }

        // Bukti pembayaran hanya boleh diunggah satu kali.
        if (!empty($order->payment_proof_path)) {
            return back()->with(
                'error',
                'Bukti pembayaran sudah berhasil diunggah. Silakan tunggu verifikasi admin.'
            );
        }

        $validated = $request->validate([
            'payment_proof' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
        ], [
            'payment_proof.required' => 'Silakan pilih bukti pembayaran terlebih dahulu.',
            'payment_proof.image' => 'File harus berupa gambar.',
            'payment_proof.mimes' => 'Format bukti pembayaran harus JPG, JPEG, PNG, atau WEBP.',
            'payment_proof.max' => 'Ukuran gambar maksimal 5 MB.',
        ]);

        // Simpan bukti pembayaran.
        $path = $validated['payment_proof']->store('payment-proofs', 'public');

        // Status pembayaran tetap menunggu verifikasi admin.
        $order->update([
            'payment_proof_path' => $path,
        ]);

        return redirect()
            ->route('checkout.show', $order->code)
            ->with('success', 'Bukti pembayaran berhasil diunggah. Silakan tunggu verifikasi admin.');
    }
}
