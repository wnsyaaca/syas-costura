@extends('layouts.costura')

@section('title', 'Detail Tracking - Sya\'s Costura')

@section('content')

@php
    $booking = $order->bookings->first();
    $address = $order->shippingAddress;
@endphp

<div class="mx-auto max-w-6xl px-4 pb-10 pt-6">

    <a href="{{ route('tracking.index') }}"
       class="inline-flex items-center gap-2 text-sm font-medium text-[#687783] transition hover:text-[#34343A]">
        ← Kembali ke Tracking
    </a>

    <div class="mb-7 mt-6">
        <p class="text-xs font-semibold uppercase tracking-widest text-[#829FB4]">
            Order Information
        </p>

        <h1 class="mt-2 font-serif text-3xl font-bold text-[#34343A] md:text-4xl">
            Detail Pesanan
        </h1>

        <p class="mt-2 text-sm text-[#687783]">
            Pantau informasi dan perkembangan pesanan jahitanmu.
        </p>
    </div>

    {{-- KODE DAN STATUS --}}
    <div class="rounded-2xl bg-white p-6 shadow-sm">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <p class="text-xs uppercase tracking-wider text-[#829FB4]">
                    Kode Pesanan
                </p>

                <h2 class="mt-2 text-xl font-bold text-[#34343A]">
                    {{ $order->code }}
                </h2>
            </div>

            <span class="inline-flex w-fit rounded-full bg-[#EAF2F6] px-5 py-2 text-sm font-semibold text-[#536D80]">
                {{ $order->status }}
            </span>
        </div>
    </div>

    {{-- INFORMASI PESANAN --}}
    <div class="mt-5 rounded-2xl bg-white p-6 shadow-sm">
        <h2 class="text-lg font-bold text-[#34343A]">
            Informasi Produk
        </h2>

        <div class="mt-5 grid gap-5 sm:grid-cols-2">

            <div>
                <p class="text-sm text-[#687783]">Nama Layanan</p>
                <p class="mt-1 font-semibold text-[#34343A]">
                    {{ $order->service->name ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-[#687783]">Seri Produk</p>
                <p class="mt-1 font-medium text-[#34343A]">
                    {{ $order->service->series ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-[#687783]">Bahan</p>
                <p class="mt-1 font-medium text-[#34343A]">
                    {{ $order->fabric->name ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-[#687783]">Ukuran</p>
                <p class="mt-1 font-medium text-[#34343A]">
                    {{ $order->size->name ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-[#687783]">Total Harga</p>
                <p class="mt-1 font-bold text-[#536D80]">
                    Rp{{ number_format($order->total_price, 0, ',', '.') }}
                </p>
            </div>

            <div>
                <p class="text-sm text-[#687783]">Tanggal Pesanan</p>
                <p class="mt-1 font-medium text-[#34343A]">
                    {{ $order->created_at ? $order->created_at->format('d F Y') : '-' }}
                </p>
            </div>

        </div>
    </div>

    {{-- INFORMASI BOOKING --}}
    @if ($booking)
        <div class="mt-5 rounded-2xl bg-white p-6 shadow-sm">
            <h2 class="text-lg font-bold text-[#34343A]">
                Informasi Booking Fitting
            </h2>

            <div class="mt-5 grid gap-5 sm:grid-cols-2">
                <div>
                    <p class="text-sm text-[#687783]">Tanggal Booking</p>
                    <p class="mt-1 font-medium text-[#34343A]">
                        {{ \Carbon\Carbon::parse($booking->booking_date)->format('d F Y') }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-[#687783]">Jam Booking</p>
                    <p class="mt-1 font-medium text-[#34343A]">
                        {{ $booking->booking_time ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-[#687783]">Status Booking</p>
                    <p class="mt-1 font-medium text-[#34343A]">
                        {{ $booking->status ?? '-' }}
                    </p>
                </div>
            </div>
        </div>
    @endif

    {{-- INFORMASI PENGIRIMAN --}}
    @if ($address)
        <div class="mt-5 rounded-2xl bg-white p-6 shadow-sm">
            <h2 class="text-lg font-bold text-[#34343A]">
                Informasi Pengiriman
            </h2>

            <div class="mt-5 grid gap-5 sm:grid-cols-2">
                <div>
                    <p class="text-sm text-[#687783]">Nama Penerima</p>
                    <p class="mt-1 font-medium text-[#34343A]">
                        {{ $address->recipient_name ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-[#687783]">Nomor Telepon</p>
                    <p class="mt-1 font-medium text-[#34343A]">
                        {{ $address->phone ?? '-' }}
                    </p>
                </div>

                <div class="sm:col-span-2">
                    <p class="text-sm text-[#687783]">Alamat Lengkap</p>
                    <p class="mt-1 font-medium leading-relaxed text-[#34343A]">
                        {{ $address->full_address ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-[#687783]">Kota</p>
                    <p class="mt-1 font-medium text-[#34343A]">
                        {{ $address->city ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-[#687783]">Kode Pos</p>
                    <p class="mt-1 font-medium text-[#34343A]">
                        {{ $address->postal_code ?? '-' }}
                    </p>
                </div>
            </div>
        </div>
    @endif

    {{-- INFORMASI PEMBAYARAN --}}
    <div class="mt-5 rounded-2xl bg-white p-6 shadow-sm">
        <h2 class="text-lg font-bold text-[#34343A]">
            Informasi Pembayaran
        </h2>

        <div class="mt-5 grid gap-5 sm:grid-cols-2">
            <div>
                <p class="text-sm text-[#687783]">Metode Pembayaran</p>
                <p class="mt-1 font-medium text-[#34343A]">
                    {{ strtoupper($order->payment_type ?? '-') }}
                </p>
            </div>

            <div>
                <p class="text-sm text-[#687783]">Status Pembayaran</p>
                <p class="mt-1 font-semibold text-[#536D80]">
                    {{ ucfirst(str_replace('_', ' ', $order->payment_status ?? 'unpaid')) }}
                </p>
            </div>

            <div>
                <p class="text-sm text-[#687783]">Jumlah DP</p>
                <p class="mt-1 font-medium text-[#34343A]">
                    Rp{{ number_format($order->dp_amount ?? 0, 0, ',', '.') }}
                </p>
            </div>

            <div>
                <p class="text-sm text-[#687783]">Tanggal Pembayaran</p>
                <p class="mt-1 font-medium text-[#34343A]">
                    {{ $order->paid_at ? $order->paid_at->format('d F Y') : 'Belum dibayar' }}
                </p>
            </div>
        </div>
    </div>

    {{-- STATUS PENGIRIMAN --}}
    <div class="mt-5 rounded-2xl bg-white p-6 shadow-sm">
        <h2 class="text-lg font-bold text-[#34343A]">
            Status Pengerjaan dan Pengiriman
        </h2>

        <div class="mt-5">
            <p class="text-sm text-[#687783]">Status Pesanan</p>
            <p class="mt-1 font-semibold text-[#536D80]">
                {{ $order->status }}
            </p>
        </div>

        <div class="mt-5">
            <p class="text-sm text-[#687783]">Nomor Resi</p>
            <p class="mt-1 font-semibold text-[#34343A]">
                {{ $order->tracking_number ?? 'Belum tersedia' }}
            </p>
        </div>
    </div>

    <div class="mt-7">
        <a href="{{ route('tracking.index') }}"
           class="inline-flex rounded-full bg-[#829FB4] px-7 py-3 text-sm font-semibold text-white transition hover:bg-[#6E8CA2]">
            Kembali ke Daftar Tracking
        </a>
    </div>

</div>

@endsection
