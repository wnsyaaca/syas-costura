@extends('layouts.admin')

@section('title', 'Data Pelanggan')
@section('page-heading', 'Manajemen Pelanggan')

@section('content')
<div class="space-y-6">

    {{-- SUMMARY --}}
    <div class="grid grid-cols-1 gap-4 md:grid-cols-3">

        <div class="rounded-2xl bg-white p-6 shadow-sm">
            <p class="text-sm text-gray-500">Total Pelanggan</p>
            <h2 class="mt-2 text-3xl font-semibold text-gray-800">
                {{ $totalCustomers }}
            </h2>
        </div>

        <div class="rounded-2xl bg-white p-6 shadow-sm">
            <p class="text-sm text-gray-500">Sudah Memesan</p>
            <h2 class="mt-2 text-3xl font-semibold text-gray-800">
                {{ $customersWithOrders }}
            </h2>
        </div>

        <div class="rounded-2xl bg-white p-6 shadow-sm">
            <p class="text-sm text-gray-500">Belum Memesan</p>
            <h2 class="mt-2 text-3xl font-semibold text-gray-800">
                {{ $customersWithoutOrders }}
            </h2>
        </div>

    </div>

    {{-- CUSTOMER TABLE --}}
    <div class="overflow-hidden rounded-2xl bg-white shadow-sm">

        <div class="flex flex-col gap-4 border-b border-gray-100 p-6 md:flex-row md:items-center md:justify-between">
            <div>
                <h2 class="text-lg font-semibold text-gray-800">
                    Daftar Pelanggan
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    Informasi akun dan aktivitas pelanggan Sya's Costura.
                </p>
            </div>

            <form action="{{ route('admin.customers.index') }}" method="GET"
                  class="flex gap-2">
                <input
                    type="text"
                    name="q"
                    value="{{ request('q') }}"
                    placeholder="Cari pelanggan..."
                    class="w-full rounded-xl border border-gray-200 px-4 py-2 text-sm focus:border-sky-300 focus:outline-none md:w-64"
                >

                <button
                    type="submit"
                    class="rounded-xl bg-slate-700 px-5 py-2 text-sm font-medium text-white hover:bg-slate-800">
                    Cari
                </button>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-gray-500">
                    <tr>
                        <th class="px-6 py-4">Pelanggan</th>
                        <th class="px-6 py-4">No. Telepon</th>
                        <th class="px-6 py-4">Alamat</th>
                        <th class="px-6 py-4 text-center">Pesanan</th>
                        <th class="px-6 py-4">Terdaftar</th>
                        <th class="px-6 py-4">Status</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    @forelse ($customers as $customer)
                        <tr class="hover:bg-slate-50/70">

                            <td class="px-6 py-4">
                                <p class="font-medium text-gray-800">
                                    {{ $customer->user->name ?? 'Nama tidak tersedia' }}
                                </p>
                                <p class="mt-1 text-xs text-gray-500">
                                    {{ $customer->user->email ?? '-' }}
                                </p>
                            </td>

                            <td class="px-6 py-4 text-gray-600">
                                {{ $customer->phone ?: '-' }}
                            </td>

                            <td class="max-w-xs px-6 py-4 text-gray-600">
                                {{ $customer->address ?: '-' }}
                            </td>

                            <td class="px-6 py-4 text-center">
                                {{ $customer->orders_count }}
                            </td>

                            <td class="px-6 py-4 text-gray-600">
                                {{ $customer->created_at?->format('d M Y') ?? '-' }}
                            </td>

                            <td class="px-6 py-4">
                                @if ($customer->orders_count > 0)
                                    <span class="rounded-full bg-sky-100 px-3 py-1 text-xs font-medium text-sky-700">
                                        Sudah Memesan
                                    </span>
                                @else
                                    <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-600">
                                        Belum Memesan
                                    </span>
                                @endif
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center">
                                <p class="font-medium text-gray-600">
                                    Data pelanggan tidak ditemukan.
                                </p>
                                <p class="mt-1 text-sm text-gray-400">
                                    Coba gunakan kata kunci pencarian lain.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="border-t border-gray-100 p-6">
            {{ $customers->links() }}
        </div>

    </div>
</div>
@endsection
