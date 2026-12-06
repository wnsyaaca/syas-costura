@extends('layouts.costura')

@section('title', 'Checkout - Sya\'s Costura')

@section('content')

<div class="max-w-6xl mx-auto px-4 pt-6 pb-10">

    {{-- HEADER --}}
    <div class="mb-7">

        <h1 class="font-serif text-3xl md:text-4xl text-[#34343A]">
            Checkout
        </h1>

        <p class="text-[#687783] mt-2">
            Lihat dan periksa pesanan online kamu.
        </p>

    </div>

    {{-- JIKA BELUM ADA PESANAN --}}
    @if($orders->isEmpty())

        <div class="bg-white border border-[#D5DEE5] rounded-3xl p-10 md:p-16 text-center">

            <div class="text-5xl text-[#829FB4] mb-5">
                ♡
            </div>

            <h2 class="font-serif text-2xl text-[#34343A] mb-3">
                Belum Ada Pesanan
            </h2>

            <p class="text-[#687783] max-w-md mx-auto mb-7">
                Kamu belum memiliki pesanan online.
                Yuk, pilih layanan yang kamu inginkan dari katalog Sya's Costura.
            </p>

            <a href="{{ route('katalog') }}"
               class="inline-block px-8 py-3 rounded-xl bg-[#829FB4] text-white hover:bg-[#6E8CA2] transition">
                Lihat Katalog
            </a>

        </div>

    @else

        <div class="grid lg:grid-cols-3 gap-7">

            {{-- DAFTAR PESANAN --}}
            <div class="lg:col-span-2 space-y-5">

                @foreach($orders as $order)

                    <div class="bg-white border border-[#D5DEE5] rounded-2xl p-6">

                        <div class="flex flex-wrap justify-between items-center gap-3 mb-5">

                            <div>
                                <p class="text-xs text-[#687783]">
                                    Kode Pesanan
                                </p>

                                <p class="font-semibold text-[#536D80] mt-1">
                                    {{ $order->code }}
                                </p>
                            </div>

                            <span class="px-4 py-2 rounded-full bg-[#EAF2F6] text-[#536D80] text-xs font-medium">
                                {{ ucfirst($order->status ?? 'Pending') }}
                            </span>

                        </div>

                        <div class="border-t border-[#D5DEE5] pt-5 space-y-3 text-sm">

                            <div class="flex justify-between gap-4">
                                <span class="text-[#687783]">
                                    Layanan
                                </span>

                                <span class="font-medium text-[#34343A] text-right">
                                    {{ $order->service->name ?? '-' }}
                                </span>
                            </div>

                            <div class="flex justify-between gap-4">
                                <span class="text-[#687783]">
                                    Jenis Kain
                                </span>

                                <span class="font-medium text-[#34343A] text-right">
                                    {{ $order->fabric->name ?? 'Tidak memilih kain' }}
                                </span>
                            </div>

                            <div class="flex justify-between gap-4">
                                <span class="text-[#687783]">
                                    Pengiriman
                                </span>

                                <span class="font-medium text-[#34343A] text-right">
                                    {{ $order->fulfillment_type
                                        ? ucfirst($order->fulfillment_type)
                                        : '-' }}
                                </span>
                            </div>

                            <div class="flex justify-between gap-4">
                                <span class="text-[#687783]">
                                    Total Harga
                                </span>

                                <span class="font-semibold text-[#536D80]">
                                    Rp {{ number_format($order->total_price ?? 0, 0, ',', '.') }}
                                </span>
                            </div>

                        </div>

                        <div class="border-t border-[#D5DEE5] mt-5 pt-5 flex flex-wrap justify-between items-center gap-4">

                            <div>
                                <p class="text-xs text-[#687783]">
                                    Pembayaran
                                </p>

                                <p class="font-semibold text-[#536D80] mt-1">
                                    Rp {{ number_format($order->dp_amount ?? 0, 0, ',', '.') }}
                                </p>
                            </div>

                            <a href="{{ route('checkout.show', $order->code) }}"
                               class="px-6 py-3 rounded-xl bg-[#829FB4] text-white text-sm hover:bg-[#6E8CA2] transition">
                                Lihat Detail
                            </a>

                        </div>

                    </div>

                @endforeach

            </div>

            {{-- RINGKASAN --}}
            <div>
                <div class="bg-white border border-[#D5DEE5] rounded-2xl p-6 sticky top-6">

                    <h2 class="font-serif text-xl text-[#34343A] mb-5">
                        Ringkasan Checkout
                    </h2>

                    <div class="space-y-4 text-sm">

                        <div class="flex justify-between gap-3">
                            <span class="text-[#687783]">
                                Jumlah Pesanan
                            </span>

                            <span class="font-medium text-[#34343A]">
                                {{ $orders->count() }} pesanan
                            </span>
                        </div>

                        <div class="border-t border-[#D5DEE5] pt-4">

                            <p class="text-[#687783] mb-2">
                                Total Seluruh Pesanan
                            </p>

                            <p class="text-2xl font-semibold text-[#536D80]">
                                Rp {{ number_format($orders->sum('total_price'), 0, ',', '.') }}
                            </p>

                        </div>

                    </div>

                    <div class="mt-6 p-4 bg-[#EAF2F6] rounded-xl">

                        <p class="text-xs text-[#687783]">
                            Informasi
                        </p>

                        <p class="text-sm text-[#536D80] mt-1">
                            Pilih tombol Lihat Detail pada pesanan untuk memeriksa rincian dan informasi pembayarannya.
                        </p>

                    </div>

                    <a href="{{ route('katalog') }}"
                       class="block text-center w-full mt-6 py-3 rounded-xl border border-[#D5DEE5] text-[#536D80] hover:bg-[#EAF2F6] transition">
                        Tambah Pesanan
                    </a>

                </div>
            </div>

        </div>

    @endif

</div>

@endsection
