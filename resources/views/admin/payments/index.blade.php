@extends('layouts.admin')

@section('title', 'Pembayaran')
@section('page-heading', 'Manajemen Pembayaran')

@section('content')

@php
    $statusLabels = [
        'unpaid' => 'Belum Dibayar',
        'dp_paid' => 'DP Dibayar',
        'paid' => 'Lunas',
        'expired' => 'Kedaluwarsa',
    ];

    $statusColors = [
        'unpaid' => 'bg-amber-100 text-amber-700',
        'dp_paid' => 'bg-blue-100 text-blue-700',
        'paid' => 'bg-emerald-100 text-emerald-700',
        'expired' => 'bg-red-100 text-red-700',
    ];
@endphp

<div class="space-y-6">

    {{-- SUMMARY --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">

        <div class="bg-white rounded-2xl p-5 shadow-sm">
            <p class="text-sm text-gray-500">Total Transaksi</p>
            <h2 class="text-2xl font-bold text-gray-800 mt-2">
                {{ $totalTransactions }}
            </h2>
        </div>

        <div class="bg-white rounded-2xl p-5 shadow-sm">
            <p class="text-sm text-gray-500">Total Nilai Pesanan</p>
            <h2 class="text-2xl font-bold text-gray-800 mt-2">
                Rp {{ number_format($totalValue, 0, ',', '.') }}
            </h2>
        </div>

        <div class="bg-white rounded-2xl p-5 shadow-sm">
            <p class="text-sm text-gray-500">Belum Dibayar</p>
            <h2 class="text-2xl font-bold text-amber-600 mt-2">
                {{ $unpaidCount }}
            </h2>
        </div>

        <div class="bg-white rounded-2xl p-5 shadow-sm">
            <p class="text-sm text-gray-500">Transaksi Lunas</p>
            <h2 class="text-2xl font-bold text-emerald-600 mt-2">
                {{ $paidCount }}
            </h2>
        </div>

    </div>

    {{-- TOTAL PEMBAYARAN --}}
    <div class="bg-white rounded-2xl p-5 shadow-sm">
        <p class="text-sm text-gray-500">Total Pembayaran Tercatat</p>
        <h2 class="text-2xl font-bold text-[#34343A] mt-2">
            Rp {{ number_format($totalReceived, 0, ',', '.') }}
        </h2>
        <p class="text-xs text-gray-400 mt-1">
            Akumulasi pembayaran DP dan pelunasan berdasarkan status transaksi.
        </p>
    </div>

    {{-- SEARCH AND FILTER --}}
    <div class="bg-white rounded-2xl p-5 shadow-sm">

        <form action="{{ route('admin.payments.index') }}"
              method="GET"
              class="flex flex-col md:flex-row gap-3">

            <input
                type="text"
                name="q"
                value="{{ request('q') }}"
                placeholder="Cari kode pesanan atau nama pelanggan..."
                class="flex-1 rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-[#829FB4] focus:ring-1 focus:ring-[#829FB4]"
            >

            <select
                name="status"
                class="rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-[#829FB4] focus:ring-1 focus:ring-[#829FB4]"
            >
                <option value="">Semua Status</option>
                @foreach ($statusLabels as $value => $label)
                    <option value="{{ $value }}"
                        @selected(request('status') === $value)>
                        {{ $label }}
                    </option>
                @endforeach
            </select>

            <button
                type="submit"
                class="rounded-xl bg-[#829FB4] px-6 py-3 text-sm font-semibold text-white hover:bg-[#6E8CA2]"
            >
                Cari
            </button>

            <a
                href="{{ route('admin.payments.index') }}"
                class="rounded-xl border border-gray-200 px-6 py-3 text-center text-sm font-semibold text-gray-600 hover:bg-gray-50"
            >
                Reset
            </a>

        </form>

    </div>

    {{-- PAYMENT TABLE --}}
    <div class="bg-white rounded-2xl shadow-sm overflow-hidden">

        <div class="p-5 border-b border-gray-100">
            <h3 class="font-bold text-gray-800">Daftar Pembayaran</h3>
            <p class="text-sm text-gray-500 mt-1">
                Informasi transaksi dan pembayaran pelanggan.
            </p>
        </div>

        <div class="overflow-x-auto">

            <table class="w-full text-sm text-left">

                <thead class="bg-gray-50 text-gray-500 uppercase text-xs">
                    <tr>
                        <th class="px-5 py-4">Pesanan</th>
                        <th class="px-5 py-4">Pelanggan</th>
                        <th class="px-5 py-4">Metode</th>
                        <th class="px-5 py-4">Total</th>
                        <th class="px-5 py-4">DP</th>
                        <th class="px-5 py-4">Sisa</th>
                        <th class="px-5 py-4">Status</th>
                        <th class="px-5 py-4">Bukti</th>
                        <th class="px-5 py-4">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">

                    @forelse ($orders as $order)

                        <tr class="hover:bg-gray-50">

                            <td class="px-5 py-4">
                                <span class="font-semibold text-gray-800">
                                    {{ $order->code }}
                                </span>
                                <p class="text-xs text-gray-400 mt-1">
                                    {{ $order->created_at?->format('d M Y') }}
                                </p>
                            </td>

                            <td class="px-5 py-4">
                                <span class="font-medium text-gray-700">
                                    {{ $order->customer?->user?->name ?? 'Pelanggan' }}
                                </span>
                            </td>

                            <td class="px-5 py-4">
                                {{ strtoupper($order->payment_type ?? '-') }}
                            </td>

                            <td class="px-5 py-4 whitespace-nowrap">
                                Rp {{ number_format($order->total_price, 0, ',', '.') }}
                            </td>

                            <td class="px-5 py-4 whitespace-nowrap">
                                Rp {{ number_format($order->dp_amount, 0, ',', '.') }}
                            </td>

                            <td class="px-5 py-4 whitespace-nowrap">
                                Rp {{ number_format($order->remaining_amount, 0, ',', '.') }}
                            </td>

                            <td class="px-5 py-4">
                                <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $statusColors[$order->payment_status] ?? 'bg-gray-100 text-gray-600' }}">
                                    {{ $statusLabels[$order->payment_status] ?? ucfirst($order->payment_status ?? '-') }}
                                </span>
                            </td>

                            <td class="px-5 py-4">
                                @if ($order->payment_proof_path)
                                    <a
                                        href="{{ asset('storage/' . $order->payment_proof_path) }}"
                                        target="_blank"
                                        class="font-semibold text-blue-600 hover:underline"
                                    >
                                        Lihat Bukti
                                    </a>
                                @else
                                    <span class="text-gray-400">Belum ada</span>
                                @endif
                            </td>

                            <td class="px-5 py-4">
                                <a
                                    href="{{ route('admin.orders.show', $order) }}"
                                    class="font-semibold text-[#829FB4] hover:text-[#6E8CA2]"
                                >
                                    Detail
                                </a>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="9" class="px-5 py-12 text-center">
                                <p class="font-semibold text-gray-600">
                                    Belum ada data pembayaran
                                </p>
                                <p class="text-sm text-gray-400 mt-1">
                                    Data transaksi akan muncul di sini.
                                </p>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="p-5 border-t border-gray-100">
            {{ $orders->links() }}
        </div>

    </div>

</div>

@endsection
