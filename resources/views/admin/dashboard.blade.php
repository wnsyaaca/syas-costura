@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('page-heading', 'Dashboard')

@section('content')

<div class="w-full min-w-0 space-y-6">

    {{-- HEADER DASHBOARD --}}
    <div>
        <p class="text-sm font-medium tracking-wider text-[#829FB4]">
            WELCOME BACK, ADMIN
        </p>

        <h2 class="mt-2 text-2xl font-semibold text-[#34343A]">
            Dashboard Sya's Costura
        </h2>

        <p class="mt-2 text-sm text-gray-500">
            Pantau aktivitas dan perkembangan toko Sya's Costura di sini.
        </p>
    </div>


    {{-- STATISTIK --}}
    <div class="grid w-full min-w-0 grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">

        {{-- TOTAL PESANAN --}}
        <div class="min-w-0 rounded-2xl bg-white p-6 shadow-sm">
            <div class="flex items-center justify-between gap-3">
                <p class="text-sm text-gray-500">Total Pesanan</p>

                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#E8EDF1] text-[#829FB4]">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7"
                              d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                </div>
            </div>

            <h3 class="mt-5 text-3xl font-semibold text-[#34343A]">
                {{ number_format($totalOrders ?? 0, 0, ',', '.') }}
            </h3>

            <p class="mt-2 text-xs text-gray-400">
                Seluruh pesanan pelanggan
            </p>
        </div>


        {{-- TOTAL PELANGGAN --}}
        <div class="min-w-0 rounded-2xl bg-white p-6 shadow-sm">
            <div class="flex items-center justify-between gap-3">
                <p class="text-sm text-gray-500">Total Pelanggan</p>

                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#E8EDF1] text-[#829FB4]">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7"
                              d="M17 20h5v-2a3 3 0 00-5.196-2.04M17 20H7m10 0v-2c0-.656-.126-1.283-.354-1.854M7 20H2v-2a3 3 0 015.196-2.04M7 20v-2c0-.656.126-1.283.354-1.854m0 0a5.002 5.002 0 019.292 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
            </div>

            <h3 class="mt-5 text-3xl font-semibold text-[#34343A]">
                {{ number_format($totalCustomers ?? 0, 0, ',', '.') }}
            </h3>

            <p class="mt-2 text-xs text-gray-400">
                Pelanggan terdaftar
            </p>
        </div>


        {{-- PESANAN PENDING --}}
        <div class="min-w-0 rounded-2xl bg-white p-6 shadow-sm">
            <div class="flex items-center justify-between gap-3">
                <p class="text-sm text-gray-500">Pesanan Pending</p>

                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#E8EDF1] text-[#829FB4]">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7"
                              d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>

            <h3 class="mt-5 text-3xl font-semibold text-[#34343A]">
                {{ number_format($pendingOrders ?? 0, 0, ',', '.') }}
            </h3>

            <p class="mt-2 text-xs text-gray-400">
                Pesanan yang menunggu
            </p>
        </div>


        {{-- PESANAN SELESAI --}}
        <div class="min-w-0 rounded-2xl bg-white p-6 shadow-sm">
            <div class="flex items-center justify-between gap-3">
                <p class="text-sm text-gray-500">Pesanan Selesai</p>

                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#E8EDF1] text-[#829FB4]">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7"
                              d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
            </div>

            <h3 class="mt-5 text-3xl font-semibold text-[#34343A]">
                {{ number_format($completedOrders ?? 0, 0, ',', '.') }}
            </h3>

            <p class="mt-2 text-xs text-gray-400">
                Pesanan yang telah selesai
            </p>
        </div>

    </div>


    {{-- TOTAL PENDAPATAN --}}
    <div class="rounded-2xl bg-white p-6 shadow-sm sm:p-8">

        <p class="text-sm font-medium tracking-wider text-[#829FB4]">
            REVENUE OVERVIEW
        </p>

        <h3 class="mt-3 text-sm text-gray-500">
            Total Nilai Pesanan
        </h3>

        <p class="mt-2 text-3xl font-semibold text-[#34343A]">
            Rp {{ number_format($totalRevenue ?? 0, 0, ',', '.') }}
        </p>

        <p class="mt-2 text-xs text-gray-400">
            Akumulasi nilai total harga seluruh pesanan.
        </p>

    </div>


    {{-- PESANAN TERBARU --}}
    <div class="w-full min-w-0 overflow-hidden rounded-2xl bg-white shadow-sm">

        <div class="flex flex-col justify-between gap-4 border-b border-[#E8EDF1] p-6 sm:flex-row sm:items-center">

            <div>
                <p class="text-sm font-medium tracking-wider text-[#829FB4]">
                    LATEST ORDERS
                </p>

                <h3 class="mt-1 text-xl font-semibold text-[#34343A]">
                    Pesanan Terbaru
                </h3>
            </div>

            <a href="{{ route('admin.orders.index') }}"
               class="inline-flex items-center justify-center rounded-xl bg-[#E8EDF1] px-5 py-3 text-sm font-semibold text-[#526575] transition hover:bg-[#DDE5EB]">
                Lihat Semua Pesanan
            </a>

        </div>


        <div class="w-full overflow-x-auto">

            <table class="w-full min-w-[650px] text-left text-sm">

                <thead>
                    <tr class="border-b border-[#E8EDF1] text-gray-500">
                        <th class="px-6 py-4 font-medium">Kode Pesanan</th>
                        <th class="px-6 py-4 font-medium">Pelanggan</th>
                        <th class="px-6 py-4 font-medium">Produk</th>
                        <th class="px-6 py-4 font-medium">Total Harga</th>
                        <th class="px-6 py-4 font-medium">Status</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($recentOrders as $order)

                        <tr class="border-b border-gray-100 transition hover:bg-[#F8FAFB]">

                            <td class="px-6 py-5">
                                <p class="font-semibold text-[#34343A]">
                                    {{ $order->code }}
                                </p>

                                <p class="mt-1 text-xs text-gray-400">
                                    {{ $order->created_at?->format('d M Y') }}
                                </p>
                            </td>

                            <td class="px-6 py-5 font-medium text-[#34343A]">
                                {{ $order->customer?->user?->name ?? 'Pelanggan' }}
                            </td>

                            <td class="px-6 py-5 text-gray-600">
                                {{ $order->service?->name ?? 'Pesanan' }}
                            </td>

                            <td class="whitespace-nowrap px-6 py-5 font-medium text-[#34343A]">
                                Rp {{ number_format($order->total_price ?? 0, 0, ',', '.') }}
                            </td>

                            <td class="px-6 py-5">
                                <span class="inline-flex rounded-full bg-[#E8EDF1] px-3 py-1 text-xs font-medium text-[#526575]">
                                    {{ $order->status ?? 'Belum tersedia' }}
                                </span>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="px-6 py-16 text-center">
                                <p class="font-semibold text-[#34343A]">
                                    Belum Ada Pesanan
                                </p>

                                <p class="mt-2 text-sm text-gray-400">
                                    Pesanan pelanggan akan muncul di sini.
                                </p>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection