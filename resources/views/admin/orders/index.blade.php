@extends('layouts.admin')

@section('title', 'Manajemen Pesanan')
@section('page-heading', 'Manajemen Pesanan')

@section('content')

<div class="space-y-6">

    {{-- HEADER --}}
    <div>
        <p class="text-sm font-medium tracking-wider text-[#829FB4]">
            ORDER MANAGEMENT
        </p>

        <h2 class="mt-1 text-2xl font-semibold text-[#34343A]">
            Daftar Pesanan
        </h2>

        <p class="mt-1 text-sm text-gray-500">
            Kelola dan pantau seluruh pesanan pelanggan Sya's Costura.
        </p>
    </div>


    {{-- DAFTAR PESANAN --}}
    <div class="rounded-2xl bg-white p-6 shadow-sm">

        {{-- FORM PENCARIAN --}}
        <form
            action="{{ route('admin.orders.index') }}"
            method="GET"
            class="mb-6 flex flex-col gap-3 sm:flex-row"
        >

            <input
                type="text"
                name="q"
                value="{{ request('q') }}"
                placeholder="Cari kode pesanan atau nama pelanggan..."
                class="min-w-0 flex-1 rounded-xl border border-[#D5DEE5] px-4 py-3 text-sm text-[#34343A] focus:border-[#829FB4] focus:outline-none focus:ring-2 focus:ring-[#B7D0E0]"
            >

            <button
                type="submit"
                class="rounded-xl bg-[#829FB4] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#6E8CA2]"
            >
                Cari Pesanan
            </button>

            @if(request('q'))
                <a
                    href="{{ route('admin.orders.index') }}"
                    class="rounded-xl bg-[#E8EDF1] px-6 py-3 text-center text-sm font-medium text-[#34343A] transition hover:bg-[#DDE5EB]"
                >
                    Reset
                </a>
            @endif

        </form>


        {{-- JUMLAH PESANAN --}}
        <div class="mb-5">
            <p class="text-sm text-gray-500">
                Total data:
                <span class="font-semibold text-[#34343A]">
                    {{ $orders->total() }} pesanan
                </span>
            </p>
        </div>


        {{-- TABEL PESANAN --}}
        <div class="overflow-x-auto">

            <table class="w-full min-w-[1000px] text-left text-sm">

                <thead>
                    <tr class="border-b border-[#E8EDF1] text-gray-500">

                        <th class="py-4 pr-4 font-medium">
                            Kode Pesanan
                        </th>

                        <th class="py-4 pr-4 font-medium">
                            Pelanggan
                        </th>

                        <th class="py-4 pr-4 font-medium">
                            Produk
                        </th>

                        <th class="py-4 pr-4 font-medium">
                            Total Harga
                        </th>

                        <th class="py-4 pr-4 font-medium">
                            Pembayaran
                        </th>

                        <th class="py-4 pr-4 font-medium">
                            Status Pesanan
                        </th>

                        <th class="py-4 font-medium">
                            Aksi
                        </th>

                    </tr>
                </thead>


                <tbody>

                    @forelse($orders as $order)

                        <tr class="border-b border-gray-100 align-top transition hover:bg-[#F8FAFB]">

                            {{-- KODE PESANAN --}}
                            <td class="py-5 pr-4">

                                <p class="font-semibold text-[#34343A]">
                                    {{ $order->code }}
                                </p>

                                <p class="mt-1 text-xs text-gray-400">
                                    {{ $order->created_at?->format('d M Y') }}
                                </p>

                            </td>


                            {{-- NAMA PELANGGAN --}}
                            <td class="py-5 pr-4">

                                <p class="font-medium text-[#34343A]">
                                    {{ $order->customer?->user?->name ?? 'Pelanggan' }}
                                </p>

                            </td>


                            {{-- PRODUK --}}
                            <td class="py-5 pr-4">

                                @if($order->orderItems->isNotEmpty())

                                    @foreach($order->orderItems as $item)

                                        <div class="mb-2 last:mb-0">

                                            <p class="font-medium text-[#34343A]">
                                                {{ $item->product_name }}
                                            </p>

                                            <p class="text-xs text-gray-400">
                                                {{ $item->quantity }} item
                                            </p>

                                        </div>

                                    @endforeach

                                @else

                                    <p class="font-medium text-[#34343A]">
                                        {{ $order->service?->name ?? 'Pesanan' }}
                                    </p>

                                @endif

                            </td>


                            {{-- TOTAL HARGA --}}
                            <td class="whitespace-nowrap py-5 pr-4">

                                <p class="font-medium text-[#34343A]">
                                    Rp {{ number_format($order->total_price ?? 0, 0, ',', '.') }}
                                </p>

                            </td>


                            {{-- STATUS PEMBAYARAN --}}
                            <td class="py-5 pr-4">

                                @php
                                    $paymentStatus = str_replace(
                                        '_',
                                        ' ',
                                        $order->payment_status ?? 'Belum tersedia'
                                    );
                                @endphp

                                <span class="inline-flex rounded-full bg-[#E8EDF1] px-3 py-1 text-xs font-medium capitalize text-[#526575]">
                                    {{ $paymentStatus }}
                                </span>

                            </td>


                            {{-- STATUS PESANAN --}}
                            <td class="py-5 pr-4">

                                @php
                                    $orderStatus = str_replace(
                                        '_',
                                        ' ',
                                        $order->status ?? 'Belum tersedia'
                                    );
                                @endphp

                                <span class="inline-flex rounded-full bg-[#EAF2F6] px-3 py-1 text-xs font-medium capitalize text-[#526575]">
                                    {{ $orderStatus }}
                                </span>

                            </td>


                            {{-- AKSI --}}
                            <td class="py-5">

                                <a
                                    href="{{ route('admin.orders.show', $order) }}"
                                    class="inline-flex whitespace-nowrap rounded-lg bg-[#E8EDF1] px-4 py-2 text-xs font-semibold text-[#526575] transition hover:bg-[#DDE5EB]"
                                >
                                    Detail
                                </a>

                            </td>

                        </tr>

                    @empty

                        {{-- JIKA BELUM ADA PESANAN --}}
                        <tr>

                            <td colspan="7" class="py-16 text-center">

                                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-[#E8EDF1]">

                                    <svg
                                        xmlns="http://www.w3.org/2000/svg"
                                        class="h-7 w-7 text-[#829FB4]"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor"
                                        stroke-width="1.5"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"
                                        />
                                    </svg>

                                </div>

                                <p class="mt-4 font-semibold text-[#34343A]">
                                    Belum Ada Pesanan
                                </p>

                                <p class="mt-2 text-sm text-gray-400">

                                    @if(request('q'))

                                        Tidak ditemukan pesanan yang sesuai dengan pencarian.

                                    @else

                                        Pesanan pelanggan akan muncul di halaman ini.

                                    @endif

                                </p>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        {{-- PAGINATION --}}
        @if($orders->hasPages())

            <div class="mt-6 border-t border-[#F1F3F5] pt-5">
                {{ $orders->links() }}
            </div>

        @endif

    </div>

</div>

@endsection
