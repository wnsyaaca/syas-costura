@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@section('page-heading', 'Dashboard')

@section('content')

<div class="space-y-6">

    {{-- WELCOME --}}
    <div>
        <p class="text-sm text-gray-500">
            Welcome back, Admin!
        </p>

        <h2 class="text-2xl font-semibold text-[#34343A] mt-1">
            Overview Dashboard
        </h2>

        <p class="text-sm text-gray-500 mt-1">
            Berikut ringkasan aktivitas Sya's Costura.
        </p>
    </div>


    {{-- STATISTICS --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">

        <div class="bg-white rounded-2xl p-6 shadow-sm">
            <p class="text-sm text-gray-500">Total Pesanan</p>
            <h3 class="text-3xl font-bold text-[#34343A] mt-3">
                {{ $totalOrders }}
            </h3>
            <p class="text-xs text-gray-400 mt-2">
                Seluruh pesanan
            </p>
        </div>

        <div class="bg-white rounded-2xl p-6 shadow-sm">
            <p class="text-sm text-gray-500">Total Pelanggan</p>
            <h3 class="text-3xl font-bold text-[#34343A] mt-3">
                {{ $totalCustomers }}
            </h3>
            <p class="text-xs text-gray-400 mt-2">
                Terdaftar di website
            </p>
        </div>

        <div class="bg-white rounded-2xl p-6 shadow-sm">
            <p class="text-sm text-gray-500">Pesanan Menunggu</p>
            <h3 class="text-3xl font-bold text-[#34343A] mt-3">
                {{ $pendingOrders }}
            </h3>
            <p class="text-xs text-gray-400 mt-2">
                Menunggu konfirmasi
            </p>
        </div>

        <div class="bg-white rounded-2xl p-6 shadow-sm">
            <p class="text-sm text-gray-500">Pesanan Selesai</p>
            <h3 class="text-3xl font-bold text-[#34343A] mt-3">
                {{ $completedOrders }}
            </h3>
            <p class="text-xs text-gray-400 mt-2">
                Pesanan diselesaikan
            </p>
        </div>

    </div>


    {{-- REVENUE --}}
    <div class="bg-white rounded-2xl p-6 shadow-sm">

        <p class="text-sm text-gray-500">
            Total Pendapatan
        </p>

        <h2 class="text-3xl font-bold text-[#34343A] mt-3">
            Rp {{ number_format($totalRevenue, 0, ',', '.') }}
        </h2>

        <p class="text-xs text-gray-400 mt-2">
            Ringkasan pendapatan pesanan
        </p>

    </div>


    {{-- RECENT ORDERS --}}
    <div class="bg-white rounded-2xl p-6 shadow-sm">

        <div class="flex items-center justify-between mb-5">
            <div>
                <h2 class="text-lg font-semibold text-[#34343A]">
                    Pesanan Terbaru
                </h2>

                <p class="text-sm text-gray-500 mt-1">
                    Daftar pesanan pelanggan terbaru.
                </p>
            </div>
        </div>

        @if ($recentOrders->isEmpty())

            <div class="text-center py-12">
                <p class="text-gray-500 font-medium">
                    Belum ada pesanan.
                </p>

                <p class="text-sm text-gray-400 mt-2">
                    Pesanan pelanggan akan muncul di sini.
                </p>
            </div>

        @else

            <div class="overflow-x-auto">

                <table class="w-full text-sm text-left">

                    <thead>
                        <tr class="text-gray-500 border-b border-gray-100">
                            <th class="py-3 pr-4">Kode Pesanan</th>
                            <th class="py-3 pr-4">Pelanggan</th>
                            <th class="py-3 pr-4">Produk</th>
                            <th class="py-3 pr-4">Total</th>
                            <th class="py-3">Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach ($recentOrders as $order)

                            <tr class="border-b border-gray-50">

                                <td class="py-4 pr-4 font-medium">
                                    {{ $order->code }}
                                </td>

                                <td class="py-4 pr-4">
                                    {{ $order->customer?->user?->name ?? 'Pelanggan' }}
                                </td>

                                <td class="py-4 pr-4">
                                    {{ $order->service?->name ?? 'Pesanan' }}
                                </td>

                                <td class="py-4 pr-4">
                                    Rp {{ number_format($order->total_price, 0, ',', '.') }}
                                </td>

                                <td class="py-4">
                                    {{ $order->status ?? 'Belum tersedia' }}
                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        @endif

    </div>

</div>

@endsection
