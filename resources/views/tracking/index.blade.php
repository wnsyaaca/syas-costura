@extends('layouts.costura')

@section('title', 'Tracking Pesanan - Sya\'s Costura')

@section('content')

<div class="max-w-6xl mx-auto px-4 pt-6 pb-10">

    {{-- HEADER --}}
    <div class="mb-7">

        <h1 class="font-serif text-3xl md:text-4xl font-bold text-[#34343A]">
            Tracking Pesanan
        </h1>

        <p class="mt-2 text-sm text-[#687783]">
            Pantau perkembangan pesanan jahitanmu dengan mudah.
        </p>

    </div>

    {{-- DAFTAR PESANAN --}}
    @forelse ($orders as $order)

        <div class="mb-5 rounded-2xl border border-[#D5DEE5] bg-white p-6 shadow-sm">

            <div class="flex flex-wrap items-start justify-between gap-4">

                <div>
                    <p class="text-xs uppercase tracking-wider text-[#829FB4]">
                        Kode Pesanan
                    </p>

                    <h2 class="mt-1 text-lg font-bold text-[#34343A]">
                        {{ $order->code }}
                    </h2>
                </div>

                <span class="rounded-full bg-[#EAF2F6] px-4 py-2 text-sm font-medium text-[#536D80]">
                    {{ $order->status }}
                </span>

            </div>

            <div class="my-5 border-t border-[#D5DEE5]"></div>

            <div class="grid gap-4 sm:grid-cols-2">

                <div>
                    <p class="text-sm text-[#687783]">
                        Layanan
                    </p>

                    <p class="mt-1 font-semibold text-[#34343A]">
                        {{ $order->service->name ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-[#687783]">
                        Total Harga
                    </p>

                    <p class="mt-1 font-semibold text-[#536D80]">
                        Rp {{ number_format($order->total_price, 0, ',', '.') }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-[#687783]">
                        Tanggal Booking
                    </p>

                    <p class="mt-1 font-medium text-[#34343A]">
                        @if($order->bookings->isNotEmpty())
                            {{ \Carbon\Carbon::parse($order->bookings->first()->booking_date)->format('d F Y') }}
                        @else
                            Belum tersedia
                        @endif
                    </p>
                </div>

                <div>
                    <p class="text-sm text-[#687783]">
                        Status Pembayaran
                    </p>

                    <p class="mt-1 font-medium text-[#34343A]">
                        {{ ucfirst(str_replace('_', ' ', $order->payment_status)) }}
                    </p>
                </div>

            </div>

            <div class="mt-6 flex flex-wrap gap-3">

                <a href="{{ route('tracking.show', $order->code) }}"
                   class="rounded-full bg-[#829FB4] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#6E8CA2]">
                    Detail Tracking →
                </a>

                <a href="{{ route('checkout.show', $order->code) }}"
                   class="rounded-full border border-[#D5DEE5] px-6 py-3 text-sm font-semibold text-[#536D80] transition hover:bg-[#EAF2F6]">
                    Lihat Checkout
                </a>

            </div>

        </div>

    @empty

        {{-- STATUS KOSONG --}}
        <div class="bg-white border border-[#D5DEE5] rounded-3xl p-10 md:p-16 text-center">

            <div class="mb-4 text-5xl">✂</div>

            <h2 class="font-serif text-2xl font-bold text-[#34343A]">
                Belum Ada Pesanan
            </h2>

            <p class="mt-3 text-sm text-[#687783]">
                Kamu belum memiliki pesanan. Yuk, temukan layanan jahit favoritmu!
            </p>

            <a href="{{ route('katalog') }}"
               class="mt-7 inline-block rounded-full bg-[#829FB4] px-7 py-3 text-sm font-semibold text-white transition hover:bg-[#6E8CA2]">
                Lihat Katalog
            </a>

        </div>

    @endforelse

</div>

@endsection
