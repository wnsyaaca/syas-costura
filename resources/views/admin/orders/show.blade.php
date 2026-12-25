@extends('layouts.admin')

@section('title', 'Detail Pesanan')
@section('page-heading', 'Detail Pesanan')

@section('content')

<div class="space-y-6">

    {{-- HEADER --}}
    <div>
        <a href="{{ route('admin.orders.index') }}"
           class="text-sm font-medium text-[#829FB4] hover:text-[#6E8CA2]">
            &larr; Kembali ke Daftar Pesanan
        </a>

        <p class="mt-5 text-sm font-medium tracking-wider text-[#829FB4]">
            ORDER DETAILS
        </p>

        <h2 class="mt-1 text-2xl font-semibold text-[#34343A]">
            Detail Pesanan
        </h2>

        <p class="mt-1 text-sm text-gray-500">
            Kode pesanan: {{ $order->code }}
        </p>
    </div>


    {{-- NOTIFIKASI SUKSES --}}
    @if(session('success'))
        <div class="rounded-xl bg-[#EAF2F6] px-5 py-4 text-sm font-medium text-[#526575]">
            {{ session('success') }}
        </div>
    @endif


    {{-- NOTIFIKASI ERROR --}}
    @if($errors->any())
        <div class="rounded-xl bg-red-50 px-5 py-4 text-sm text-red-700">
            <p class="mb-2 font-semibold">
                Ada data yang perlu diperbaiki:
            </p>

            <ul class="list-inside list-disc space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif


    {{-- INFORMASI PESANAN DAN PELANGGAN --}}
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">

        {{-- INFORMASI PESANAN --}}
        <div class="rounded-2xl bg-white p-6 shadow-sm">

            <h3 class="mb-5 text-lg font-semibold text-[#34343A]">
                Informasi Pesanan
            </h3>

            <div class="space-y-4">

                <div>
                    <p class="text-sm text-gray-400">
                        Kode Pesanan
                    </p>

                    <p class="mt-1 font-semibold text-[#34343A]">
                        {{ $order->code }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-400">
                        Tanggal Pesanan
                    </p>

                    <p class="mt-1 font-medium text-[#34343A]">
                        {{ $order->created_at?->format('d M Y, H:i') ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-400">
                        Jenis Pemenuhan
                    </p>

                    <p class="mt-1 font-medium capitalize text-[#34343A]">
                        {{ str_replace('_', ' ', $order->fulfillment_type ?? '-') }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-400">
                        Nomor Resi
                    </p>

                    <p class="mt-1 font-medium text-[#34343A]">
                        {{ $order->tracking_number ?: 'Belum tersedia' }}
                    </p>
                </div>

            </div>
        </div>


        {{-- INFORMASI PELANGGAN --}}
        <div class="rounded-2xl bg-white p-6 shadow-sm">

            <h3 class="mb-5 text-lg font-semibold text-[#34343A]">
                Informasi Pelanggan
            </h3>

            <div class="space-y-4">

                <div>
                    <p class="text-sm text-gray-400">
                        Nama Pelanggan
                    </p>

                    <p class="mt-1 font-semibold text-[#34343A]">
                        {{ $order->customer?->user?->name ?? 'Pelanggan' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-400">
                        Email
                    </p>

                    <p class="mt-1 font-medium text-[#34343A]">
                        {{ $order->customer?->user?->email ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-400">
                        Nomor Telepon
                    </p>

                    <p class="mt-1 font-medium text-[#34343A]">
                        {{ $order->customer?->phone ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-400">
                        Alamat Pelanggan
                    </p>

                    <p class="mt-1 font-medium text-[#34343A]">
                        {{ $order->customer?->address ?? '-' }}
                    </p>
                </div>

            </div>
        </div>

    </div>


    {{-- PRODUK YANG DIPESAN --}}
    <div class="rounded-2xl bg-white p-6 shadow-sm">

        <h3 class="mb-5 text-lg font-semibold text-[#34343A]">
            Produk yang Dipesan
        </h3>

        @if($order->orderItems->isNotEmpty())

            <div class="space-y-4">

                @foreach($order->orderItems as $item)

                    <div class="flex flex-col justify-between gap-3 rounded-xl bg-[#F8FAFB] p-4 sm:flex-row sm:items-center">

                        <div>

                            <p class="font-semibold text-[#34343A]">
                                {{ $item->product_name }}
                            </p>

                            <p class="mt-1 text-sm text-gray-500">
                                Jumlah: {{ $item->quantity }}
                            </p>

                            <p class="text-sm text-gray-500">
                                Warna: {{ $item->color ?: '-' }}
                            </p>

                            <p class="text-sm text-gray-500">
                                Ukuran: {{ $item->size_label ?: '-' }}
                            </p>

                        </div>

                        <div class="sm:text-right">

                            <p class="text-xs text-gray-400">
                                Subtotal
                            </p>

                            <p class="font-semibold text-[#34343A]">
                                Rp {{ number_format($item->line_total ?? 0, 0, ',', '.') }}
                            </p>

                        </div>

                    </div>

                @endforeach

            </div>

        @else

            <div class="rounded-xl bg-[#F8FAFB] p-4">

                <p class="font-medium text-[#34343A]">
                    {{ $order->service?->name ?? 'Produk pesanan' }}
                </p>

                <p class="mt-1 text-sm text-gray-500">
                    Detail item belum tersedia.
                </p>

            </div>

        @endif

    </div>


    {{-- INFORMASI PEMBAYARAN --}}
    <div class="rounded-2xl bg-white p-6 shadow-sm">

        <h3 class="mb-5 text-lg font-semibold text-[#34343A]">
            Informasi Pembayaran
        </h3>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">

            <div>
                <p class="text-sm text-gray-400">
                    Total Harga
                </p>

                <p class="mt-1 text-lg font-semibold text-[#34343A]">
                    Rp {{ number_format($order->total_price ?? 0, 0, ',', '.') }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-400">
                    Jenis Pembayaran
                </p>

                <p class="mt-1 font-medium capitalize text-[#34343A]">
                    {{ $order->payment_type ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-400">
                    Status Pembayaran
                </p>

                <p class="mt-1 font-medium capitalize text-[#34343A]">
                    {{ str_replace('_', ' ', $order->payment_status ?? '-') }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-400">
                    Jumlah DP
                </p>

                <p class="mt-1 font-medium text-[#34343A]">
                    Rp {{ number_format($order->dp_amount ?? 0, 0, ',', '.') }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-400">
                    Sisa Pembayaran
                </p>

                <p class="mt-1 font-medium text-[#34343A]">
                    Rp {{ number_format($order->remaining_amount ?? 0, 0, ',', '.') }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-400">
                    Tanggal Pembayaran
                </p>

                <p class="mt-1 font-medium text-[#34343A]">
                    {{ $order->paid_at?->format('d M Y, H:i') ?? 'Belum dibayar' }}
                </p>
            </div>

        </div>

    </div>


    {{-- FORM KELOLA PESANAN --}}
    <div class="rounded-2xl bg-white p-6 shadow-sm">

        <div class="mb-6">

            <p class="text-sm font-medium tracking-wider text-[#829FB4]">
                ADMIN CONTROL
            </p>

            <h3 class="mt-1 text-lg font-semibold text-[#34343A]">
                Kelola Pesanan
            </h3>

            <p class="mt-1 text-sm text-gray-500">
                Perbarui status pesanan, pembayaran, dan nomor resi.
            </p>

        </div>


        <form
            action="{{ route('admin.orders.update', $order) }}"
            method="POST"
            class="space-y-5"
        >

            @csrf
            @method('PATCH')


            {{-- STATUS PESANAN --}}
            <div>

                <label class="mb-2 block text-sm font-medium text-[#34343A]">
                    Status Pesanan
                </label>

                <select
                    name="status"
                    required
                    class="w-full rounded-xl border border-[#D5DEE5] bg-white px-4 py-3 text-sm text-[#34343A] focus:border-[#829FB4] focus:outline-none focus:ring-2 focus:ring-[#B7D0E0]"
                >

                    @if(!in_array($order->status, $statuses))
                        <option value="{{ $order->status }}" selected>
                            {{ $order->status }} (Status saat ini)
                        </option>
                    @endif

                    @foreach($statuses as $status)

                        <option
                            value="{{ $status }}"
                            @selected(old('status', $order->status) === $status)
                        >
                            {{ $status }}
                        </option>

                    @endforeach

                </select>

            </div>


            {{-- STATUS PEMBAYARAN --}}
            <div>

                <label class="mb-2 block text-sm font-medium text-[#34343A]">
                    Status Pembayaran
                </label>

                <select
                    name="payment_status"
                    required
                    class="w-full rounded-xl border border-[#D5DEE5] bg-white px-4 py-3 text-sm text-[#34343A] focus:border-[#829FB4] focus:outline-none focus:ring-2 focus:ring-[#B7D0E0]"
                >

                    @foreach($paymentStatuses as $paymentStatus)

                        <option
                            value="{{ $paymentStatus }}"
                            @selected(old('payment_status', $order->payment_status) === $paymentStatus)
                        >
                            {{ ucfirst(str_replace('_', ' ', $paymentStatus)) }}
                        </option>

                    @endforeach

                </select>

            </div>


            {{-- NOMOR RESI --}}
            @if($order->fulfillment_type === 'delivery')

                <div>

                    <label class="mb-2 block text-sm font-medium text-[#34343A]">
                        Nomor Resi Pengiriman
                    </label>

                    <input
                        type="text"
                        name="tracking_number"
                        value="{{ old('tracking_number', $order->tracking_number) }}"
                        placeholder="Masukkan nomor resi"
                        class="w-full rounded-xl border border-[#D5DEE5] px-4 py-3 text-sm text-[#34343A] focus:border-[#829FB4] focus:outline-none focus:ring-2 focus:ring-[#B7D0E0]"
                    >

                </div>

            @else

                <input
                    type="hidden"
                    name="tracking_number"
                    value="{{ old('tracking_number', $order->tracking_number) }}"
                >

            @endif


            {{-- CATATAN --}}
            <div>

                <label class="mb-2 block text-sm font-medium text-[#34343A]">
                    Catatan Perubahan
                </label>

                <textarea
                    name="note"
                    rows="3"
                    placeholder="Contoh: Pesanan sudah selesai diperiksa dan siap dikirim."
                    class="w-full rounded-xl border border-[#D5DEE5] px-4 py-3 text-sm text-[#34343A] focus:border-[#829FB4] focus:outline-none focus:ring-2 focus:ring-[#B7D0E0]"
                >{{ old('note') }}</textarea>

            </div>


            {{-- TOMBOL SIMPAN --}}
            <button
                type="submit"
                class="rounded-xl bg-[#829FB4] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#6E8CA2]"
            >
                Simpan Perubahan
            </button>

        </form>

    </div>


    {{-- RIWAYAT PERUBAHAN --}}
    <div class="rounded-2xl bg-white p-6 shadow-sm">

        <h3 class="mb-5 text-lg font-semibold text-[#34343A]">
            Riwayat Perubahan Pesanan
        </h3>

        @if($order->statusLogs->isNotEmpty())

            <div class="space-y-5">

                @foreach($order->statusLogs->sortByDesc('created_at') as $log)

                    <div class="border-l-2 border-[#B7D0E0] pl-5">

                        <p class="font-semibold text-[#34343A]">
                            {{ $log->status }}
                        </p>

                        <p class="mt-1 text-sm text-gray-500">
                            {{ $log->note ?: 'Tidak ada catatan.' }}
                        </p>

                        <p class="mt-2 text-xs text-gray-400">
                            {{ $log->created_at?->format('d M Y, H:i') }}
                        </p>

                    </div>

                @endforeach

            </div>

        @else

            <p class="text-sm text-gray-400">
                Belum ada riwayat perubahan pesanan.
            </p>

        @endif

    </div>

</div>

@endsection
