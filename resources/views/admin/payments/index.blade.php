@extends('layouts.admin')

@section('title', 'Pembayaran')
@section('page-heading', 'Manajemen Pembayaran')

@section('content')

@php
    $statusLabels = [
        'unpaid' => 'Belum Dibayar',
        'waiting_verification' => 'Menunggu Verifikasi',
        'paid' => 'Lunas',
        'expired' => 'Kedaluwarsa',
    ];

    $statusColors = [
        'unpaid' => 'bg-amber-100 text-amber-700',
        'waiting_verification' => 'bg-blue-100 text-blue-700',
        'paid' => 'bg-emerald-100 text-emerald-700',
        'expired' => 'bg-red-100 text-red-700',
    ];
@endphp

<div class="space-y-6">

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="rounded-xl bg-[#EAF2F6] px-5 py-4 text-sm font-medium text-[#526575]">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="rounded-xl bg-red-50 px-5 py-4 text-sm font-medium text-red-700">
            {{ session('error') }}
        </div>
    @endif

    {{-- SUMMARY --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

        <div class="rounded-2xl bg-white p-5 shadow-sm">
            <p class="text-sm text-gray-500">Total Transaksi</p>
            <h2 class="mt-2 text-2xl font-bold text-gray-800">
                {{ $totalTransactions }}
            </h2>
        </div>

        <div class="rounded-2xl bg-white p-5 shadow-sm">
            <p class="text-sm text-gray-500">Belum Dibayar</p>
            <h2 class="mt-2 text-2xl font-bold text-amber-600">
                {{ $unpaidCount }}
            </h2>
        </div>

        <div class="rounded-2xl bg-white p-5 shadow-sm">
            <p class="text-sm text-gray-500">Menunggu Verifikasi</p>
            <h2 class="mt-2 text-2xl font-bold text-blue-600">
                {{ $waitingVerificationCount }}
            </h2>
        </div>

        <div class="rounded-2xl bg-white p-5 shadow-sm">
            <p class="text-sm text-gray-500">Transaksi Lunas</p>
            <h2 class="mt-2 text-2xl font-bold text-emerald-600">
                {{ $paidCount }}
            </h2>
        </div>

    </div>

    {{-- TOTAL PEMBAYARAN --}}
    <div class="rounded-2xl bg-white p-5 shadow-sm">
        <p class="text-sm text-gray-500">Total Pembayaran Terverifikasi</p>
        <h2 class="mt-2 text-2xl font-bold text-[#34343A]">
            Rp {{ number_format($totalReceived, 0, ',', '.') }}
        </h2>
        <p class="mt-1 text-xs text-gray-400">
            Hanya transaksi berstatus Lunas yang dihitung.
        </p>
    </div>

    {{-- SEARCH AND FILTER --}}
    <div class="rounded-2xl bg-white p-5 shadow-sm">
        <form
            action="{{ route('admin.payments.index') }}"
            method="GET"
            class="flex flex-col gap-3 md:flex-row"
        >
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

                @foreach($statusLabels as $value => $label)
                    <option
                        value="{{ $value }}"
                        @selected(request('status') === $value)
                    >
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
    <div class="overflow-hidden rounded-2xl bg-white shadow-sm">

        <div class="border-b border-gray-100 p-5">
            <h3 class="font-bold text-gray-800">Daftar Pembayaran</h3>
            <p class="mt-1 text-sm text-gray-500">
                Periksa bukti transfer sebelum mengonfirmasi pembayaran pelanggan.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">

                <thead class="bg-gray-50 text-xs uppercase text-gray-500">
                    <tr>
                        <th class="px-5 py-4">Pesanan</th>
                        <th class="px-5 py-4">Pelanggan</th>
                        <th class="px-5 py-4">Metode</th>
                        <th class="px-5 py-4">Total Pembayaran</th>
                        <th class="px-5 py-4">Status</th>
                        <th class="px-5 py-4">Bukti Transfer</th>
                        <th class="px-5 py-4">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">

                    @forelse($orders as $order)

                        @php
                            $displayStatus = $order->payment_status;

                            if (
                                $order->payment_status === 'unpaid'
                                && $order->payment_proof_path
                            ) {
                                $displayStatus = 'waiting_verification';
                            }
                        @endphp

                        <tr class="hover:bg-gray-50">

                            <td class="px-5 py-4">
                                <span class="font-semibold text-gray-800">
                                    {{ $order->code }}
                                </span>

                                <p class="mt-1 text-xs text-gray-400">
                                    {{ $order->created_at?->format('d M Y') }}
                                </p>
                            </td>

                            <td class="px-5 py-4">
                                <span class="font-medium text-gray-700">
                                    {{ $order->customer?->user?->name ?? 'Pelanggan' }}
                                </span>
                            </td>

                            <td class="px-5 py-4">
                                Transfer Bank BRI
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 font-semibold text-gray-800">
                                Rp {{ number_format($order->total_price ?? 0, 0, ',', '.') }}
                            </td>

                            <td class="px-5 py-4">
                                <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $statusColors[$displayStatus] ?? 'bg-gray-100 text-gray-600' }}">
                                    {{ $statusLabels[$displayStatus] ?? ucfirst($displayStatus) }}
                                </span>
                            </td>

                            <td class="px-5 py-4">
                                @if($order->payment_proof_path)
                                    <a
                                        href="{{ asset('storage/' . $order->payment_proof_path) }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="font-semibold text-blue-600 hover:underline"
                                    >
                                        Lihat Bukti
                                    </a>
                                @else
                                    <span class="text-gray-400">
                                        Belum ada
                                    </span>
                                @endif
                            </td>

                            <td class="px-5 py-4">
                                <div class="flex min-w-[150px] flex-col items-start gap-2">

                                    <a
                                        href="{{ route('admin.orders.show', $order) }}"
                                        class="font-semibold text-[#829FB4] hover:text-[#6E8CA2]"
                                    >
                                        Detail Pesanan
                                    </a>

                                    @if(
                                        $order->payment_status === 'unpaid'
                                        && $order->payment_proof_path
                                        && $order->status !== 'Dibatalkan'
                                    )
                                        <form
                                            action="{{ route('admin.payments.verify', $order) }}"
                                            method="POST"
                                            onsubmit="return confirm('Pastikan dana sudah masuk ke rekening. Verifikasi pembayaran pesanan ini?')"
                                        >
                                            @csrf
                                            @method('PATCH')

                                            <button
                                                type="submit"
                                                class="rounded-lg bg-[#829FB4] px-3 py-2 text-xs font-semibold text-white transition hover:bg-[#6E8CA2]"
                                            >
                                                Verifikasi Pembayaran
                                            </button>
                                        </form>
                                    @elseif($order->payment_status === 'paid')
                                        <span class="text-xs font-semibold text-emerald-600">
                                            Sudah Diverifikasi
                                        </span>
                                    @elseif($order->status === 'Dibatalkan')
                                        <span class="text-xs text-red-500">
                                            Pesanan Dibatalkan
                                        </span>
                                    @else
                                        <span class="text-xs text-gray-400">
                                            Menunggu Bukti Transfer
                                        </span>
                                    @endif

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="px-5 py-12 text-center">
                                <p class="font-semibold text-gray-600">
                                    Belum ada data pembayaran
                                </p>
                                <p class="mt-1 text-sm text-gray-400">
                                    Data transaksi akan muncul di sini.
                                </p>
                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>
        </div>

        <div class="border-t border-gray-100 p-5">
            {{ $orders->links() }}
        </div>

    </div>

</div>

@endsection
