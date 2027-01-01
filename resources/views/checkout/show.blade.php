@extends('layouts.costura')

@section('title', 'Detail Pesanan - Sya\'s Costura')

@section('content')

@php
    $booking = $order->bookings->first();
    $shipping = $order->shippingAddress;

    $isPaid = $order->payment_status === 'paid';
    $isCancelled = strtolower($order->status ?? '') === 'dibatalkan';
    $hasProof = !empty($order->payment_proof_path);
@endphp

<div class="max-w-5xl mx-auto px-4 py-10">

    {{-- HEADER --}}
    <div class="mb-8">
        <p class="text-sm tracking-[0.2em] uppercase text-[#829FB4]">
            Sya's Costura
        </p>

        <h1 class="font-serif text-3xl md:text-4xl text-[#34343A] mt-2">
            Detail Pesanan
        </h1>

        <p class="text-[#687783] mt-2">
            Selesaikan pembayaran dan pantau proses pesanan kamu di sini.
        </p>
    </div>

    @if(session('success'))
        <div class="mb-6 rounded-xl bg-[#EAF2F6] p-4 text-sm text-[#536D80]">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="mb-6 rounded-xl bg-red-50 p-4 text-sm text-red-700">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="mb-6 rounded-xl bg-red-50 p-4 text-sm text-red-700">
            <p class="font-semibold mb-1">Bukti pembayaran belum berhasil diunggah:</p>
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid lg:grid-cols-3 gap-6">

        {{-- DETAIL PESANAN --}}
        <div class="lg:col-span-2 space-y-6">

            <div class="bg-white border border-[#D5DEE5] rounded-2xl p-6">
                <h2 class="font-serif text-xl text-[#34343A] mb-5">
                    Detail Pesanan
                </h2>

                <div class="space-y-4 text-sm">

                    <div class="flex justify-between gap-4">
                        <span class="text-[#687783]">Kode Pesanan</span>
                        <span class="font-semibold text-[#536D80]">
                            {{ $order->code }}
                        </span>
                    </div>

                    <div class="flex justify-between gap-4">
                        <span class="text-[#687783]">Layanan</span>
                        <span class="font-medium text-right text-[#34343A]">
                            {{ $order->service->name ?? '-' }}
                        </span>
                    </div>

                    <div class="flex justify-between gap-4">
                        <span class="text-[#687783]">Jenis Kain</span>
                        <span class="font-medium text-right text-[#34343A]">
                            {{ $order->fabric->name ?? 'Tidak memilih kain' }}
                        </span>
                    </div>

                    <div class="flex justify-between gap-4">
                        <span class="text-[#687783]">Ukuran</span>
                        <span class="font-medium text-right text-[#34343A]">
                            {{ $order->size->size_name ?? '-' }}
                        </span>
                    </div>

                    <div class="flex justify-between gap-4">
                        <span class="text-[#687783]">Tanggal Booking</span>
                        <span class="font-medium text-right text-[#34343A]">
                            {{ $booking?->booking_date
                                ? \Carbon\Carbon::parse($booking->booking_date)->format('d/m/Y')
                                : '-' }}
                        </span>
                    </div>

                    <div class="flex justify-between gap-4">
                        <span class="text-[#687783]">Jam Booking</span>
                        <span class="font-medium text-right text-[#34343A]">
                            {{ $booking?->time_slot ?? '-' }}
                        </span>
                    </div>

                    <div class="flex justify-between gap-4">
                        <span class="text-[#687783]">Jenis Booking</span>
                        <span class="font-medium text-right text-[#34343A]">
                            {{ $booking
                                ? ($booking->booking_type === 'fitting'
                                    ? 'Fitting'
                                    : 'Janji Pengambilan')
                                : '-' }}
                        </span>
                    </div>

                    <div class="flex justify-between gap-4">
                        <span class="text-[#687783]">Pengiriman</span>
                        <span class="font-medium text-right text-[#34343A]">
                            {{ $order->fulfillment_type
                                ? ucfirst($order->fulfillment_type)
                                : '-' }}
                        </span>
                    </div>

                </div>
            </div>

            {{-- ALAMAT PENGIRIMAN --}}
            @if($order->fulfillment_type === 'delivery' && $shipping)
                <div class="bg-white border border-[#D5DEE5] rounded-2xl p-6">
                    <h2 class="font-serif text-xl text-[#34343A] mb-4">
                        Alamat Pengiriman
                    </h2>

                    <p class="font-semibold text-[#34343A]">
                        {{ $shipping->recipient_name }}
                    </p>

                    <p class="text-sm text-[#687783] mt-2">
                        {{ $shipping->full_address }}
                    </p>

                    <p class="text-sm text-[#687783]">
                        {{ $shipping->city }} - {{ $shipping->postal_code }}
                    </p>
                </div>
            @endif

            {{-- STATUS PESANAN --}}
            <div class="bg-[#E8EDF1] border border-[#D5DEE5] rounded-2xl p-6">
                <h2 class="font-serif text-xl text-[#34343A] mb-3">
                    Status Pesanan
                </h2>

                <span class="inline-block px-4 py-2 rounded-full bg-white text-[#536D80] text-sm font-medium">
                    {{ $order->status ?? 'Belum tersedia' }}
                </span>

                <p class="text-sm text-[#687783] mt-3">
                    Status pembayaran:
                    <strong class="text-[#34343A]">
                        {{ $isPaid
                            ? 'Sudah Dibayar'
                            : ($hasProof ? 'Menunggu Verifikasi Admin' : 'Menunggu Pembayaran') }}
                    </strong>
                </p>
            </div>

            {{-- PEMBAYARAN --}}
            <div class="bg-white border border-[#D5DEE5] rounded-2xl p-6">
                <h2 class="font-serif text-xl text-[#34343A] mb-2">
                    Pembayaran Transfer Bank
                </h2>

                <p class="text-sm text-[#687783] mb-5">
                    Silakan transfer sesuai nominal berikut. Pastikan nama penerima dan nomor rekening sudah benar.
                </p>

                <div class="rounded-xl bg-[#EAF2F6] p-5 space-y-4">
                    <div>
                        <p class="text-xs text-[#687783] uppercase tracking-wider">
                            Bank
                        </p>
                        <p class="font-semibold text-lg text-[#34343A] mt-1">
                            Bank BRI
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-[#687783] uppercase tracking-wider">
                            Nomor Rekening
                        </p>
                        <p class="font-semibold text-xl tracking-wide text-[#536D80] mt-1">
                            164901029253532
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-[#687783] uppercase tracking-wider">
                            Atas Nama
                        </p>
                        <p class="font-semibold text-[#34343A] mt-1">
                            WAN SYASYA CHANTIKA AFIQAH
                        </p>
                    </div>

                    <div class="border-t border-[#D5DEE5] pt-4">
                        <p class="text-xs text-[#687783] uppercase tracking-wider">
                            Total Transfer
                        </p>
                        <p class="font-bold text-2xl text-[#536D80] mt-1">
                            Rp {{ number_format($order->total_price ?? 0, 0, ',', '.') }}
                        </p>
                    </div>
                </div>

                <p class="text-xs text-[#687783] mt-4">
                    Pembayaran dilakukan secara penuh. Pesanan akan diproses setelah pembayaran berhasil diverifikasi oleh admin.
                </p>

                {{-- BUKTI PEMBAYARAN --}}
                <div class="mt-6">
                    <h3 class="font-semibold text-[#34343A] mb-3">
                        Bukti Pembayaran
                    </h3>

                    @if($isPaid)

                        <div class="rounded-xl bg-[#EAF2F6] p-4 text-sm text-[#536D80]">
                            Pembayaran kamu sudah diverifikasi. Terima kasih!
                        </div>

                    @elseif($isCancelled)

                        <div class="rounded-xl bg-red-50 p-4 text-sm text-red-700">
                            Pesanan ini sudah dibatalkan. Upload bukti pembayaran tidak tersedia.
                        </div>

                    @elseif($hasProof)

                        <div class="rounded-xl bg-[#EAF2F6] p-4">
                            <p class="text-sm font-medium text-[#536D80] mb-3">
                                Bukti pembayaran berhasil diunggah.
                            </p>

                            <a href="{{ asset('storage/' . $order->payment_proof_path) }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="block">
                                <img
                                    src="{{ asset('storage/' . $order->payment_proof_path) }}"
                                    alt="Bukti pembayaran"
                                    class="max-h-72 rounded-lg border border-[#D5DEE5] object-contain bg-white"
                                >
                            </a>

                            <div class="mt-4 rounded-lg bg-white p-3">
                                <p class="text-sm font-semibold text-[#536D80]">
                                    Menunggu Verifikasi Admin
                                </p>

                                <p class="text-xs text-[#687783] mt-1">
                                    Bukti pembayaran kamu sudah diterima. Silakan tunggu admin memeriksa dan memverifikasi pembayaran.
                                </p>
                            </div>
                        </div>

                    @else

                        <form
                            action="{{ route('checkout.payment-proof.store', $order->code) }}"
                            method="POST"
                            enctype="multipart/form-data"
                            class="space-y-4"
                        >
                            @csrf

                            <div>
                                <label for="payment_proof" class="block text-sm font-medium text-[#34343A] mb-2">
                                    Pilih Foto Bukti Transfer
                                </label>

                                <input
                                    type="file"
                                    id="payment_proof"
                                    name="payment_proof"
                                    accept="image/jpeg,image/png,image/webp"
                                    required
                                    class="block w-full text-sm text-[#687783] file:mr-4 file:rounded-lg file:border-0 file:bg-[#EAF2F6] file:px-4 file:py-2 file:text-sm file:font-medium file:text-[#536D80] hover:file:bg-[#DDE8EF]"
                                >

                                <p class="text-xs text-[#687783] mt-2">
                                    Format JPG, JPEG, PNG, atau WEBP. Maksimal 5 MB.
                                </p>
                            </div>

                            <button
                                type="submit"
                                class="w-full py-3 rounded-xl bg-[#829FB4] text-white font-medium hover:bg-[#6E8CA2] transition"
                            >
                                Unggah Bukti Pembayaran
                            </button>
                        </form>

                    @endif
                </div>
            </div>

        </div>

        {{-- RINGKASAN PEMBAYARAN --}}
        <div>
            <div class="bg-white border border-[#D5DEE5] rounded-2xl p-6 sticky top-6">
                <h2 class="font-serif text-xl text-[#34343A] mb-5">
                    Ringkasan Pembayaran
                </h2>

                <div class="space-y-4 text-sm">
                    <div class="flex justify-between gap-3">
                        <span class="text-[#687783]">Total Harga</span>
                        <span class="font-medium text-[#34343A]">
                            Rp {{ number_format($order->total_price ?? 0, 0, ',', '.') }}
                        </span>
                    </div>

                    <div class="flex justify-between gap-3">
                        <span class="text-[#687783]">Metode Pembayaran</span>
                        <span class="font-medium text-[#34343A]">
                            Transfer BRI
                        </span>
                    </div>

                    <div class="border-t border-[#D5DEE5] pt-4">
                        <div class="flex justify-between gap-3">
                            <span class="text-[#687783] font-medium">
                                Total yang harus dibayar
                            </span>

                            <span class="font-bold text-[#536D80] text-right">
                                Rp {{ number_format($order->total_price ?? 0, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>

                    <div class="flex justify-between gap-3">
                        <span class="text-[#687783]">Status</span>
                        <span class="font-semibold text-right {{ $isPaid ? 'text-green-700' : 'text-[#536D80]' }}">
                            {{ $isPaid
                                ? 'Lunas'
                                : ($hasProof ? 'Menunggu Verifikasi' : 'Belum Dibayar') }}
                        </span>
                    </div>
                </div>

                <a href="{{ route('tracking.show', $order->code) }}"
                   class="block text-center w-full mt-6 py-3 rounded-xl bg-[#829FB4] text-white hover:bg-[#6E8CA2] transition">
                    Lihat Tracking Pesanan
                </a>

                <a href="{{ route('katalog') }}"
                   class="block text-center w-full mt-3 py-3 rounded-xl border border-[#D5DEE5] text-[#536D80] hover:bg-[#EAF2F6] transition">
                    Kembali ke Katalog
                </a>
            </div>
        </div>

    </div>
</div>
@endsection
