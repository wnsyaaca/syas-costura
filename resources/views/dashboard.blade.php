@extends('layouts.admin')

@section('title', 'Dashboard Admin | Sya’s Costura')
@section('page-heading', 'Dashboard')

@section('content')

<div class="mb-8 flex flex-col justify-between gap-3 sm:flex-row sm:items-end">
    <div>
        <p class="mb-2 text-[10px] font-bold tracking-[2px] text-[#829FB4]">
            OVERVIEW
        </p>
        <h1 class="text-2xl font-bold tracking-tight text-[#34343A] sm:text-3xl">
            Dashboard
        </h1>
        <p class="mt-2 text-sm text-[#82909B]">
            Selamat datang kembali! Berikut ringkasan toko Sya's Costura.
        </p>
    </div>

    <div class="text-xs font-medium text-[#82909B]">
        {{ now()->translatedFormat('l, d F Y') }}
    </div>
</div>

<!-- STATISTIK -->
<div class="mb-8 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

    <div class="admin-card p-5">
        <div class="flex items-center justify-between">
            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#EAF2F6] text-xl text-[#526E83]">
                ▣
            </div>
            <span class="text-[10px] font-bold tracking-wider text-[#9AA8B2]">
                PESANAN
            </span>
        </div>

        <p class="mt-5 text-sm font-medium text-[#82909B]">Total Pesanan</p>
        <h2 class="mt-1 text-3xl font-bold text-[#34343A]">—</h2>
        <p class="mt-2 text-[11px] text-[#9AA8B2]">Seluruh transaksi pelanggan</p>
    </div>

    <div class="admin-card p-5">
        <div class="flex items-center justify-between">
            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#F2F0E9] text-xl text-[#8B8063]">
                ◷
            </div>
            <span class="text-[10px] font-bold tracking-wider text-[#9AA8B2]">
                PENDING
            </span>
        </div>

        <p class="mt-5 text-sm font-medium text-[#82909B]">Menunggu Konfirmasi</p>
        <h2 class="mt-1 text-3xl font-bold text-[#34343A]">—</h2>
        <p class="mt-2 text-[11px] text-[#9AA8B2]">Pesanan yang perlu diperiksa</p>
    </div>

    <div class="admin-card p-5">
        <div class="flex items-center justify-between">
            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#EAF2F6] text-xl text-[#526E83]">
                ◫
            </div>
            <span class="text-[10px] font-bold tracking-wider text-[#9AA8B2]">
                PROCESS
            </span>
        </div>

        <p class="mt-5 text-sm font-medium text-[#82909B]">Sedang Diproses</p>
        <h2 class="mt-1 text-3xl font-bold text-[#34343A]">—</h2>
        <p class="mt-2 text-[11px] text-[#9AA8B2]">Pesanan dalam pengerjaan</p>
    </div>

    <div class="admin-card p-5">
        <div class="flex items-center justify-between">
            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#EAF1EC] text-xl text-[#66836E]">
                ✓
            </div>
            <span class="text-[10px] font-bold tracking-wider text-[#9AA8B2]">
                COMPLETED
            </span>
        </div>

        <p class="mt-5 text-sm font-medium text-[#82909B]">Pesanan Selesai</p>
        <h2 class="mt-1 text-3xl font-bold text-[#34343A]">—</h2>
        <p class="mt-2 text-[11px] text-[#9AA8B2]">Pesanan yang telah diselesaikan</p>
    </div>

</div>

<!-- PENDAPATAN -->
<div class="mb-8 grid grid-cols-1 gap-4 lg:grid-cols-3">

    <div class="admin-card overflow-hidden p-6 lg:col-span-2">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <p class="text-[10px] font-bold tracking-[2px] text-[#829FB4]">
                    FINANCIAL OVERVIEW
                </p>
                <h2 class="mt-2 text-lg font-bold text-[#34343A]">
                    Ringkasan Pendapatan
                </h2>
                <p class="mt-1 text-xs text-[#82909B]">
                    Total pembayaran yang berhasil diterima.
                </p>
            </div>

            <div class="rounded-xl bg-[#EAF2F6] px-4 py-3">
                <p class="text-[10px] font-semibold text-[#82909B]">
                    TOTAL PENDAPATAN
                </p>
                <p class="mt-1 text-xl font-bold text-[#34343A]">
                    —
                </p>
            </div>
        </div>

        <div class="mt-7 flex min-h-36 items-center justify-center rounded-xl bg-[#F5F7F9] p-5 text-center">
            <div>
                <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-full bg-white text-xl text-[#829FB4]">
                    ◫
                </div>
                <p class="text-sm font-semibold text-[#687783]">
                    Grafik pendapatan
                </p>
                <p class="mt-1 text-xs text-[#9AA8B2]">
                    Akan ditampilkan setelah data transaksi dihubungkan.
                </p>
            </div>
        </div>
    </div>

    <div class="admin-card p-6">
        <p class="text-[10px] font-bold tracking-[2px] text-[#829FB4]">
            QUICK ACCESS
        </p>

        <h2 class="mt-2 text-lg font-bold text-[#34343A]">
            Kelola Toko
        </h2>

        <p class="mt-1 text-xs leading-5 text-[#82909B]">
            Akses fitur pengelolaan Sya's Costura.
        </p>

        <div class="mt-6 space-y-3">
            <div class="flex items-center gap-3 rounded-xl bg-[#F3F6F8] p-3">
                <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-white text-[#526E83]">
                    ▣
                </div>
                <div>
                    <p class="text-xs font-bold text-[#34343A]">Pesanan</p>
                    <p class="mt-1 text-[10px] text-[#82909B]">Kelola transaksi</p>
                </div>
            </div>

            <div class="flex items-center gap-3 rounded-xl bg-[#F3F6F8] p-3">
                <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-white text-[#526E83]">
                    ▤
                </div>
                <div>
                    <p class="text-xs font-bold text-[#34343A]">Pembayaran</p>
                    <p class="mt-1 text-[10px] text-[#82909B]">Periksa pembayaran</p>
                </div>
            </div>

            <div class="flex items-center gap-3 rounded-xl bg-[#F3F6F8] p-3">
                <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-white text-[#526E83]">
                    ◇
                </div>
                <div>
                    <p class="text-xs font-bold text-[#34343A]">Katalog</p>
                    <p class="mt-1 text-[10px] text-[#82909B]">Kelola koleksi produk</p>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- PESANAN TERBARU -->
<div class="admin-card overflow-hidden">

    <div class="flex flex-col justify-between gap-3 border-b border-[#E8EDF1] p-6 sm:flex-row sm:items-center">
        <div>
            <p class="text-[10px] font-bold tracking-[2px] text-[#829FB4]">
                RECENT ACTIVITY
            </p>
            <h2 class="mt-2 text-lg font-bold text-[#34343A]">
                Pesanan Terbaru
            </h2>
            <p class="mt-1 text-xs text-[#82909B]">
                Daftar transaksi terbaru dari pelanggan.
            </p>
        </div>

        <span class="rounded-full bg-[#EAF2F6] px-4 py-2 text-[10px] font-bold text-[#526E83]">
            ORDER MANAGEMENT
        </span>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full min-w-[650px] text-left">
            <thead class="bg-[#F5F7F9]">
                <tr class="text-[10px] font-bold tracking-wider text-[#82909B]">
                    <th class="px-6 py-4">KODE PESANAN</th>
                    <th class="px-6 py-4">PELANGGAN</th>
                    <th class="px-6 py-4">TANGGAL</th>
                    <th class="px-6 py-4">TOTAL</th>
                    <th class="px-6 py-4">STATUS</th>
                </tr>
            </thead>

            <tbody>
                <tr>
                    <td colspan="5" class="px-6 py-12 text-center">
                        <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-full bg-[#EAF2F6] text-xl text-[#829FB4]">
                            ▣
                        </div>
                        <p class="text-sm font-semibold text-[#687783]">
                            Data pesanan belum dihubungkan
                        </p>
                        <p class="mt-1 text-xs text-[#9AA8B2]">
                            Daftar pesanan akan muncul setelah integrasi database selesai.
                        </p>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

</div>

@endsection
