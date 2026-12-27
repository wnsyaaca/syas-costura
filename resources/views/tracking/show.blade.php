@extends('layouts.costura')

@section('title', 'Detail Tracking - Sya\'s Costura')

@section('content')

@php
    $address = $order->shippingAddress;

    $statusLabels = [
        'Pending' => 'Menunggu Konfirmasi',
        'Diproses' => 'Pesanan Dikonfirmasi',
        'Sedang Dijahit' => 'Sedang Dijahit',
        'Pemeriksaan' => 'Pemeriksaan Produk',
        'Siap Dikirim' => 'Siap Dikirim',
        'Dikirim' => 'Dalam Pengiriman',
        'Pesanan Sampai' => 'Pesanan Sampai',
        'Selesai' => 'Pesanan Selesai',
        'Dibatalkan' => 'Pesanan Dibatalkan',
    ];

    $progressStatuses = [
        'Pending',
        'Diproses',
        'Sedang Dijahit',
        'Pemeriksaan',
        'Siap Dikirim',
        'Dikirim',
        'Pesanan Sampai',
        'Selesai',
    ];

    $currentStatus = $order->status;
    $currentLabel = $statusLabels[$currentStatus] ?? $currentStatus;
    $isCancelled = $currentStatus === 'Dibatalkan';
    $currentProgress = array_search($currentStatus, $progressStatuses, true);

    $statusLogs = $order->statusLogs ?? collect();

    if ($statusLogs->isEmpty()) {
        $statusLogs = collect([
            (object) [
                'status' => $order->status,
                'note' => 'Status awal pesanan.',
                'created_at' => $order->created_at,
                'user' => null,
            ],
        ]);
    }

    $paymentLabels = [
        'unpaid' => $order->payment_proof_path
            ? 'Menunggu Verifikasi'
            : 'Menunggu Pembayaran',
        'paid' => 'Lunas',
        'expired' => 'Kedaluwarsa',
    ];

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

            <span class="inline-flex w-fit rounded-full px-5 py-2 text-sm font-semibold
                {{ $isCancelled ? 'bg-red-50 text-red-600' : 'bg-[#EAF2F6] text-[#536D80]' }}">
                {{ $currentLabel }}
            </span>
        </div>
    </div>

    {{-- PROGRESS PESANAN --}}
    <div class="mt-5 rounded-2xl bg-white p-6 shadow-sm">

        <h2 class="text-lg font-bold text-[#34343A]">
            Perjalanan Pesanan
        </h2>

        <p class="mt-1 text-sm text-[#687783]">
            Ikuti setiap tahap pengerjaan pesananmu.
        </p>

        @if($isCancelled)

            <div class="mt-5 rounded-xl bg-red-50 p-4">
                <p class="font-semibold text-red-700">
                    Pesanan Dibatalkan
                </p>

                <p class="mt-1 text-sm text-red-600">
                    Pesanan ini telah dibatalkan. Silakan hubungi admin jika membutuhkan informasi lebih lanjut.
                </p>
            </div>

        @else

            <div class="mt-6">

                <div class="mb-2 flex justify-between text-xs text-[#687783]">
                    <span>Progress Pesanan</span>

                    <span>
                        {{ $currentProgress === false ? 0 : $currentProgress + 1 }}
                        / {{ count($progressStatuses) }} tahap
                    </span>
                </div>

                <div class="h-2 overflow-hidden rounded-full bg-[#E8EDF1]">
                    <div
                        class="h-full rounded-full bg-[#829FB4] transition-all duration-500"
                        style="width: {{ $currentProgress === false ? 0 : (($currentProgress + 1) / count($progressStatuses)) * 100 }}%">
                    </div>
                </div>

            </div>

            <div class="mt-7 grid grid-cols-2 gap-4 sm:grid-cols-4">

                @foreach($progressStatuses as $index => $status)

                    @php
                        $isCompleted = $currentProgress !== false && $index <= $currentProgress;
                        $isActive = $currentStatus === $status;
                    @endphp

                    <div class="flex items-start gap-3">

                        <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full text-xs font-bold
                            {{ $isCompleted ? 'bg-[#829FB4] text-white' : 'bg-[#E8EDF1] text-[#829FB4]' }}">
                            @if($isCompleted)
                                ✓
                            @else
                                {{ $index + 1 }}
                            @endif
                        </div>

                        <div>
                            <p class="text-xs font-semibold leading-relaxed
                                {{ $isActive ? 'text-[#536D80]' : 'text-[#687783]' }}">
                                {{ $statusLabels[$status] }}
                            </p>
                        </div>

                    </div>

                @endforeach

            </div>

        @endif

        {{-- RIWAYAT STATUS --}}
        <div class="mt-8 border-t border-[#E8EDF1] pt-6">

            <h3 class="text-base font-bold text-[#34343A]">
                Riwayat Pembaruan
            </h3>

            <div class="mt-6">

                @foreach($statusLogs as $log)

                    @php
                        $logLabel = $statusLabels[$log->status] ?? $log->status;
                    @endphp

                    <div class="relative flex gap-4 pb-7 last:pb-0">

                        @if(!$loop->last)
                            <div class="absolute left-[11px] top-7 h-full w-0.5 bg-[#D5DEE5]"></div>
                        @endif

                        <div class="relative z-10 flex h-6 w-6 shrink-0 items-center justify-center rounded-full
                            {{ $loop->last ? 'bg-[#829FB4]' : 'bg-[#DDE5EB]' }}">
                            <span class="h-2 w-2 rounded-full bg-white"></span>
                        </div>

                        <div class="min-w-0 flex-1">

                            <p class="font-semibold text-[#34343A]">
                                {{ $logLabel }}
                            </p>

                            <p class="mt-1 text-sm leading-relaxed text-[#687783]">
                                {{ $log->note ?: 'Status pesanan telah diperbarui.' }}
                            </p>

                            <p class="mt-2 text-xs text-[#829FB4]">
                                {{ $log->created_at ? $log->created_at->format('d M Y, H:i') : '-' }}
                            </p>

                        </div>

                    </div>

                @endforeach

            </div>
        </div>

    </div>

    {{-- INFORMASI PRODUK --}}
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

    {{-- INFORMASI PENGIRIMAN --}}
    @if($address)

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

            <div class="mt-5 border-t border-[#E8EDF1] pt-5">
                <p class="text-sm text-[#687783]">
                    Nomor Resi
                </p>

                <p class="mt-1 font-semibold text-[#536D80]">
                    {{ $order->tracking_number ?: 'Belum tersedia' }}
                </p>
            </div>

        </div>

    @elseif($order->fulfillment_type === 'delivery')

        <div class="mt-5 rounded-2xl bg-white p-6 shadow-sm">

            <h2 class="text-lg font-bold text-[#34343A]">
                Informasi Pengiriman
            </h2>

            <p class="mt-3 text-sm text-[#687783]">
                Nomor resi:
                <span class="font-semibold text-[#536D80]">
                    {{ $order->tracking_number ?: 'Belum tersedia' }}
                </span>
            </p>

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
                    Transfer Bank BRI
                </p>
            </div>

            <div>
                <p class="text-sm text-[#687783]">Status Pembayaran</p>
                <p class="mt-1 font-semibold text-[#536D80]">
                    {{ $paymentLabels[$order->payment_status] ?? ucfirst($order->payment_status ?? 'unpaid') }}
                </p>
            </div>

            <div>
                <p class="text-sm text-[#687783]">Total Dibayar</p>
                <p class="mt-1 font-medium text-[#34343A]">
                    Rp{{ number_format($order->payment_status === 'paid' ? $order->total_price : 0, 0, ',', '.') }}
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

    <div class="mt-7">
        <a href="{{ route('tracking.index') }}"
           class="inline-flex rounded-full bg-[#829FB4] px-7 py-3 text-sm font-semibold text-white transition hover:bg-[#6E8CA2]">
            Kembali ke Daftar Tracking
        </a>
    </div>

</div>

@endsection
