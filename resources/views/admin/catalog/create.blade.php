@extends('layouts.admin')

@section('title', 'Tambah Produk')
@section('page-heading', 'Tambah Produk')

@section('content')

<div class="mx-auto w-full max-w-4xl space-y-6">

    {{-- HEADER --}}
    <div>
        <p class="text-sm font-medium tracking-wider text-[#829FB4]">
            CATALOG MANAGEMENT
        </p>

        <h2 class="mt-2 text-2xl font-semibold text-[#34343A]">
            Tambah Produk Baru
        </h2>

        <p class="mt-2 text-sm text-gray-500">
            Tambahkan produk baru ke koleksi Sya's Costura.
        </p>
    </div>

    {{-- FORM --}}
    <form
        action="{{ route('admin.catalog.store') }}"
        method="POST"
        enctype="multipart/form-data"
        class="space-y-6 rounded-2xl bg-white p-6 shadow-sm sm:p-8"
    >
        @csrf

        {{-- INFORMASI PRODUK --}}
        <div>
            <h3 class="text-lg font-semibold text-[#34343A]">
                Informasi Produk
            </h3>
            <p class="mt-1 text-sm text-gray-400">
                Masukkan informasi dasar produk.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

            {{-- KATEGORI --}}
            <div>
                <label for="category_id" class="mb-2 block text-sm font-medium text-[#34343A]">
                    Kategori <span class="text-red-500">*</span>
                </label>

                <select
                    id="category_id"
                    name="category_id"
                    required
                    class="w-full rounded-xl border border-[#D5DEE5] bg-white px-4 py-3 text-sm focus:border-[#829FB4] focus:outline-none"
                >
                    <option value="">Pilih kategori</option>

                    @foreach($categories as $category)
                        <option
                            value="{{ $category->id }}"
                            @selected(old('category_id') == $category->id)
                        >
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- NAMA PRODUK --}}
            <div>
                <label for="name" class="mb-2 block text-sm font-medium text-[#34343A]">
                    Nama Produk <span class="text-red-500">*</span>
                </label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    required
                    maxlength="255"
                    placeholder="Contoh: Baby Tee Reloaded"
                    class="w-full rounded-xl border border-[#D5DEE5] px-4 py-3 text-sm focus:border-[#829FB4] focus:outline-none"
                >
            </div>

            {{-- SERIES --}}
            <div class="sm:col-span-2">
                <label for="series" class="mb-2 block text-sm font-medium text-[#34343A]">
                    Series / Koleksi
                </label>

                <input
                    type="text"
                    id="series"
                    name="series"
                    value="{{ old('series', 'Y2K Collection') }}"
                    maxlength="255"
                    placeholder="Contoh: Y2K Collection"
                    class="w-full rounded-xl border border-[#D5DEE5] px-4 py-3 text-sm focus:border-[#829FB4] focus:outline-none"
                >
            </div>

            {{-- DESKRIPSI --}}
            <div class="sm:col-span-2">
                <label for="description" class="mb-2 block text-sm font-medium text-[#34343A]">
                    Deskripsi Produk
                </label>

                <textarea
                    id="description"
                    name="description"
                    rows="5"
                    placeholder="Jelaskan detail dan karakteristik produk..."
                    class="w-full rounded-xl border border-[#D5DEE5] px-4 py-3 text-sm focus:border-[#829FB4] focus:outline-none"
                >{{ old('description') }}</textarea>
            </div>

        </div>

        <div class="border-t border-[#E8EDF1]"></div>

        {{-- HARGA DAN BAHAN --}}
        <div>
            <h3 class="text-lg font-semibold text-[#34343A]">
                Harga dan Kebutuhan Bahan
            </h3>
        </div>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

            <div>
                <label for="price" class="mb-2 block text-sm font-medium text-[#34343A]">
                    Harga Produk (Rp) <span class="text-red-500">*</span>
                </label>

                <input
                    type="number"
                    id="price"
                    name="price"
                    value="{{ old('price') }}"
                    min="0"
                    step="1000"
                    required
                    placeholder="Contoh: 350000"
                    class="w-full rounded-xl border border-[#D5DEE5] px-4 py-3 text-sm focus:border-[#829FB4] focus:outline-none"
                >
            </div>

            <div>
                <label for="fabric_need_meter" class="mb-2 block text-sm font-medium text-[#34343A]">
                    Kebutuhan Kain (Meter) <span class="text-red-500">*</span>
                </label>

                <input
                    type="number"
                    id="fabric_need_meter"
                    name="fabric_need_meter"
                    value="{{ old('fabric_need_meter') }}"
                    min="0"
                    step="0.1"
                    required
                    placeholder="Contoh: 2.5"
                    class="w-full rounded-xl border border-[#D5DEE5] px-4 py-3 text-sm focus:border-[#829FB4] focus:outline-none"
                >
            </div>

        </div>

        <div class="border-t border-[#E8EDF1]"></div>

        {{-- FOTO PRODUK --}}
        <div>
            <h3 class="text-lg font-semibold text-[#34343A]">
                Foto Produk
            </h3>
            <p class="mt-1 text-sm text-gray-400">
                Format JPG, JPEG, PNG, atau WEBP. Maksimal 5 MB per foto.
            </p>
        </div>

        <div class="space-y-5">

            <div>
                <label for="image" class="mb-2 block text-sm font-medium text-[#34343A]">
                    Foto Utama
                </label>

                <input
                    type="file"
                    id="image"
                    name="image"
                    accept=".jpg,.jpeg,.png,.webp"
                    class="block w-full rounded-xl border border-[#D5DEE5] text-sm text-gray-600 file:mr-4 file:border-0 file:bg-[#E8EDF1] file:px-4 file:py-3 file:font-medium file:text-[#526575]"
                >
            </div>

            <div>
                <label for="gallery" class="mb-2 block text-sm font-medium text-[#34343A]">
                    Foto Galeri
                </label>

                <input
                    type="file"
                    id="gallery"
                    name="gallery[]"
                    accept=".jpg,.jpeg,.png,.webp"
                    multiple
                    class="block w-full rounded-xl border border-[#D5DEE5] text-sm text-gray-600 file:mr-4 file:border-0 file:bg-[#E8EDF1] file:px-4 file:py-3 file:font-medium file:text-[#526575]"
                >

                <p class="mt-2 text-xs text-gray-400">
                    Maksimal 8 foto tambahan.
                </p>
            </div>

        </div>

        <div class="border-t border-[#E8EDF1]"></div>

        {{-- VARIASI PRODUK --}}
        <div>
            <h3 class="text-lg font-semibold text-[#34343A]">
                Variasi Produk
            </h3>
            <p class="mt-1 text-sm text-gray-400">
                Pisahkan setiap pilihan dengan koma.
            </p>
        </div>

        <div class="space-y-5">

            <div>
                <label for="available_colors" class="mb-2 block text-sm font-medium text-[#34343A]">
                    Pilihan Warna
                </label>

                <textarea
                    id="available_colors"
                    name="available_colors"
                    rows="3"
                    placeholder="Contoh: Black, White, Baby Blue, Silver"
                    class="w-full rounded-xl border border-[#D5DEE5] px-4 py-3 text-sm focus:border-[#829FB4] focus:outline-none"
                >{{ old('available_colors') }}</textarea>
            </div>

            <div>
                <label for="standard_sizes" class="mb-2 block text-sm font-medium text-[#34343A]">
                    Ukuran Standar
                </label>

                <textarea
                    id="standard_sizes"
                    name="standard_sizes"
                    rows="3"
                    placeholder="Contoh: XS, S, M, L, XL"
                    class="w-full rounded-xl border border-[#D5DEE5] px-4 py-3 text-sm focus:border-[#829FB4] focus:outline-none"
                >{{ old('standard_sizes') }}</textarea>
            </div>

            <label class="flex items-start gap-3 rounded-xl bg-[#F5F8FA] p-4">
                <input
                    type="checkbox"
                    name="allow_custom_size"
                    value="1"
                    @checked(old('allow_custom_size'))
                    class="mt-1 h-4 w-4 rounded border-gray-300 text-[#829FB4] focus:ring-[#829FB4]"
                >

                <span>
                    <span class="block text-sm font-medium text-[#34343A]">
                        Izinkan ukuran custom
                    </span>

                    <span class="mt-1 block text-xs text-gray-500">
                        Pelanggan dapat memasukkan ukuran tubuh sesuai kebutuhan.
                    </span>
                </span>
            </label>

        </div>

        {{-- TOMBOL --}}
        <div class="flex flex-col-reverse gap-3 border-t border-[#E8EDF1] pt-6 sm:flex-row sm:justify-end">

            <a
                href="{{ route('admin.catalog.index') }}"
                class="rounded-xl bg-[#E8EDF1] px-6 py-3 text-center text-sm font-semibold text-[#526575] transition hover:bg-[#DDE5EB]"
            >
                Batal
            </a>

            <button
                type="submit"
                class="rounded-xl bg-[#829FB4] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#6E8CA2]"
            >
                Simpan Produk
            </button>

        </div>

    </form>

</div>

@endsection
