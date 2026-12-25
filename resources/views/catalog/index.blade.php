@extends('layouts.costura')

@section('title', 'Katalog Koleksi - Sya\'s Costura')

@section('content')
<div class="min-h-screen bg-[#E8EDF1] pb-16">

    {{-- Header katalog --}}
    <section class="relative overflow-hidden">
        <div class="relative h-64 overflow-hidden sm:h-72">
            <img
                src="https://images.pexels.com/photos/7147600/pexels-photo-7147600.jpeg"
                alt="Y2K fashion collection"
                class="h-full w-full object-cover"
            >
            <div class="absolute inset-0 bg-[#C8D8E9]/65"></div>

            <div class="absolute inset-0 flex flex-col items-center justify-center px-5 text-center">
                <p class="text-xs font-semibold tracking-[0.35em] text-gray-700">
                    DISCOVER OUR COLLECTION
                </p>
                <h1 class="mt-3 text-3xl font-semibold tracking-wide text-[#34343A] sm:text-5xl">
                    Katalog Koleksi
                </h1>
                <p class="mt-3 max-w-lg text-sm text-gray-700">
                    Find your style, express your own fashion era.
                </p>
            </div>
        </div>
    </section>

    <div class="mx-auto max-w-6xl px-4 pt-10">

        {{-- Intro --}}
        <div class="mb-8 flex flex-col justify-between gap-3 sm:flex-row sm:items-end">
            <div>
                <p class="text-xs font-semibold tracking-[0.25em] text-[#829FB4]">
                    SYA'S COSTURA COLLECTION
                </p>
                <h2 class="mt-2 text-2xl font-semibold text-[#34343A]">
                    Find Your Favorite Pieces
                </h2>
                <p class="mt-2 text-sm text-[#687783]">
                    Explore our latest collection and discover your signature look.
                </p>
            </div>

            <p class="text-sm text-[#687783]">
                {{ $services->total() }} produk ditemukan
            </p>
        </div>

        {{-- Search and filter --}}
        <form action="{{ route('katalog') }}" method="GET"
              class="mb-8 flex flex-col gap-3 rounded-2xl bg-white p-4 shadow-sm sm:flex-row">

            <input
                type="text"
                name="q"
                value="{{ request('q') }}"
                placeholder="Cari produk favorit..."
                class="min-w-0 flex-1 rounded-xl border border-[#D5DEE5] bg-white px-4 py-3 text-sm text-[#34343A] outline-none transition focus:border-[#829FB4]"
            >

            <select
                name="category"
                class="rounded-xl border border-[#D5DEE5] bg-white px-4 py-3 text-sm text-[#34343A] outline-none focus:border-[#829FB4]"
            >
                <option value="">Semua Kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->slug }}"
                        @selected(request('category') == $category->slug)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>

            <button
                type="submit"
                class="rounded-xl bg-[#829FB4] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#6E8CA2]"
            >
                Cari
            </button>

            @if (request()->filled('q') || request()->filled('category'))
                <a href="{{ route('katalog') }}"
                   class="rounded-xl border border-[#D5DEE5] px-5 py-3 text-center text-sm font-medium text-[#687783] transition hover:bg-[#F5F8FA]">
                    Reset
                </a>
            @endif
        </form>

        {{-- Category shortcuts --}}
        <div class="mb-8 flex flex-wrap gap-2">
            <a href="{{ route('katalog') }}"
               class="rounded-full px-5 py-2 text-sm font-medium transition
               {{ !request('category') ? 'bg-[#829FB4] text-white' : 'bg-white text-[#687783] hover:bg-[#DDE5EB]' }}">
                All Collection
            </a>

            @foreach ($categories as $category)
                <a href="{{ route('katalog', ['category' => $category->slug]) }}"
                   class="rounded-full px-5 py-2 text-sm font-medium transition
                   {{ request('category') == $category->slug ? 'bg-[#829FB4] text-white' : 'bg-white text-[#687783] hover:bg-[#DDE5EB]' }}">
                    {{ $category->name }}
                </a>
            @endforeach
        </div>

        {{-- Product grid --}}
        <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4 sm:gap-6">

            @forelse ($services as $service)
                <a href="{{ route('katalog.show', $service) }}"
                   class="group overflow-hidden rounded-2xl bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-md">

                    <div class="relative h-52 overflow-hidden bg-[#EAF2F6] sm:h-64">
                        @php
                            $productImage = $service->image_path
                                ?: ($service->gallery_images[0] ?? null);
                        @endphp

                        @if ($productImage)
                            <img
                                src="{{ asset('storage/' . $productImage) }}"
                                alt="{{ $service->name }}"
                                class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
                            >
                        @else
                            <div class="flex h-full items-center justify-center text-sm text-[#829FB4]">
                                Sya's Costura
                            </div>
                        @endif

                        <span class="absolute left-3 top-3 rounded-full bg-white/90 px-3 py-1 text-[10px] font-semibold tracking-wider text-[#687783]">
                            Y2K COLLECTION
                        </span>
                    </div>

                    <div class="p-3 sm:p-4">
                        <p class="text-[10px] font-medium uppercase tracking-wider text-[#829FB4]">
                            {{ $service->category?->name ?? 'Collection' }}
                        </p>

                        <h3 class="mt-1 line-clamp-2 text-sm font-semibold text-[#34343A] sm:text-base">
                            {{ $service->name }}
                        </h3>

                        <p class="mt-2 text-sm font-semibold text-[#34343A]">
                            Rp{{ number_format((float) $service->price, 0, ',', '.') }}
                        </p>

                        <p class="mt-3 text-xs font-semibold tracking-wide text-[#829FB4] transition group-hover:text-[#526F85]">
                            VIEW DETAILS →
                        </p>
                    </div>
                </a>

            @empty
                <div class="col-span-full rounded-2xl bg-white px-5 py-16 text-center">
                    <h3 class="text-lg font-semibold text-[#34343A]">
                        Produk belum ditemukan
                    </h3>
                    <p class="mt-2 text-sm text-[#687783]">
                        Coba kata kunci atau kategori lainnya.
                    </p>
                    <a href="{{ route('katalog') }}"
                       class="mt-5 inline-flex rounded-full bg-[#829FB4] px-6 py-3 text-sm font-semibold text-white hover:bg-[#6E8CA2]">
                        Lihat Semua Produk
                    </a>
                </div>
            @endforelse

        </div>

        {{-- Pagination --}}
        @if ($services->hasPages())
            <div class="mt-10">
                {{ $services->onEachSide(1)->links() }}
            </div>
        @endif

    </div>
</div>
@endsection
