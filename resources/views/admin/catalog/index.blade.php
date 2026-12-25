@extends('layouts.admin')

@section('title', 'Katalog Produk')
@section('page-heading', 'Katalog Produk')

@section('content')
<div class="space-y-6">

    @if (session('success'))
        <div class="rounded-xl bg-green-50 px-5 py-3 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="rounded-xl bg-red-50 px-5 py-3 text-sm text-red-700">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="rounded-xl bg-red-50 px-5 py-3 text-sm text-red-700">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div class="rounded-2xl bg-white p-5 shadow-sm">
            <p class="text-sm text-gray-500">Total Produk</p>
            <h2 class="mt-2 text-3xl font-semibold text-gray-800">
                {{ $totalProducts }}
            </h2>
        </div>

        <div class="rounded-2xl bg-white p-5 shadow-sm">
            <p class="text-sm text-gray-500">Total Kategori</p>
            <h2 class="mt-2 text-3xl font-semibold text-gray-800">
                {{ $totalCategories }}
            </h2>
        </div>
    </div>

    <div class="rounded-2xl bg-white p-5 shadow-sm">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <h2 class="text-lg font-semibold text-gray-800">Daftar Produk</h2>
                <p class="mt-1 text-sm text-gray-500">
                    Kelola koleksi produk Sya's Costura.
                </p>
            </div>

            <a href="{{ route('admin.catalog.create') }}"
               class="rounded-xl bg-[#829FB4] px-5 py-3 text-center text-sm font-semibold text-white hover:bg-[#6E8CA2]">
                + Tambah Produk
            </a>
        </div>

        <form action="{{ route('admin.catalog.index') }}" method="GET"
              class="mt-6 flex flex-col gap-3 sm:flex-row">

            <input type="text"
                   name="q"
                   value="{{ request('q') }}"
                   placeholder="Cari nama atau deskripsi produk..."
                   class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm">

            <select name="category"
                    class="rounded-xl border border-gray-200 px-4 py-3 text-sm">
                <option value="">Semua Kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}"
                        @selected(request('category') == $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>

            <button type="submit"
                    class="rounded-xl bg-gray-800 px-6 py-3 text-sm font-semibold text-white">
                Cari
            </button>

            <a href="{{ route('admin.catalog.index') }}"
               class="rounded-xl border border-gray-200 px-6 py-3 text-center text-sm">
                Reset
            </a>
        </form>

        <div class="mt-6 overflow-x-auto">
            <table class="w-full min-w-[850px] text-left text-sm">
                <thead>
                    <tr class="border-b border-gray-100 text-xs uppercase text-gray-500">
                        <th class="px-4 py-4">Produk</th>
                        <th class="px-4 py-4">Kategori</th>
                        <th class="px-4 py-4">Harga</th>
                        <th class="px-4 py-4">Kebutuhan Kain</th>
                        <th class="px-4 py-4">Pesanan</th>
                        <th class="px-4 py-4">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    @forelse ($services as $service)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-4">
                                <div class="flex items-center gap-3">
                                    @if ($service->image_path)
                                        <img src="{{ asset('storage/' . $service->image_path) }}"
                                             alt="{{ $service->name }}"
                                             class="h-14 w-14 rounded-xl object-cover">
                                    @else
                                        <div class="flex h-14 w-14 items-center justify-center rounded-xl bg-[#E8EDF1] text-xs text-gray-400">
                                            No Image
                                        </div>
                                    @endif

                                    <div>
                                        <p class="font-semibold text-gray-800">
                                            {{ $service->name }}
                                        </p>
                                        <p class="mt-1 text-xs text-gray-500">
                                            {{ $service->series ?? 'Tanpa seri' }}
                                        </p>
                                    </div>
                                </div>
                            </td>

                            <td class="px-4 py-4 text-gray-600">
                                {{ $service->category->name ?? '-' }}
                            </td>

                            <td class="px-4 py-4 font-medium text-gray-800">
                                Rp{{ number_format($service->price, 0, ',', '.') }}
                            </td>

                            <td class="px-4 py-4 text-gray-600">
                                {{ number_format($service->fabric_need_meter, 1, ',', '.') }} m
                            </td>

                            <td class="px-4 py-4 text-gray-600">
                                {{ $service->orders_count }}
                            </td>

                            <td class="px-4 py-4">
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('admin.catalog.edit', $service) }}"
                                       class="rounded-lg bg-[#E8EDF1] px-3 py-2 text-xs font-semibold text-gray-700">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.catalog.destroy', $service) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="rounded-lg bg-red-50 px-3 py-2 text-xs font-semibold text-red-600">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-12 text-center text-gray-500">
                                Belum ada produk yang ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $services->links() }}
        </div>
    </div>
</div>
@endsection
