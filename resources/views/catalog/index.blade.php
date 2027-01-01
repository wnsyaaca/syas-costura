@extends('layouts.costura')

@section('title', 'Katalog Koleksi - Sya\'s Costura')

@section('content')
<div class="min-h-screen bg-[#E8EDF1] pb-16">

    <div class="mx-auto max-w-7xl px-5 pt-12 sm:px-8 lg:px-10">

        {{-- INTRO --}}
        <div class="mb-8 flex flex-col justify-between gap-3 sm:flex-row sm:items-end">
            <div>
                <p class="text-[11px] font-semibold uppercase tracking-[0.3em] text-[#829FB4]">
                    SYA'S COSTURA COLLECTION
                </p>

                <h1 class="mt-2 font-serif text-3xl text-[#34343A] sm:text-4xl">
                    Discover The Collection.
                </h1>

                <p class="mt-3 text-sm text-[#687783] sm:text-base">
                    Explore the pieces and find your next favorite look.
                </p>
            </div>

            <p class="text-sm text-[#687783]">
                Showing <span class="font-semibold text-[#34343A]">{{ $services->total() }}</span> pieces
            </p>
        </div>

        {{-- SEARCH & CATEGORY FILTER --}}
        <form
            action="{{ route('katalog') }}"
            method="GET"
            class="mb-8"
        >
            <div class="flex flex-col gap-3 rounded-2xl bg-white p-3 sm:flex-row sm:items-center sm:gap-3 sm:p-4">

                {{-- SEARCH INPUT --}}
                <div class="relative min-w-0 flex-1">
                    <div class="pointer-events-none absolute inset-y-0 left-4 flex items-center text-[#829FB4]">
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            width="19"
                            height="19"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.7"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        >
                            <circle cx="11" cy="11" r="8"/>
                            <path d="m21 21-4.35-4.35"/>
                        </svg>
                    </div>

                    <input
                        type="search"
                        name="q"
                        value="{{ request('q') }}"
                        placeholder="Search your favorite pieces..."
                        class="h-12 w-full rounded-xl border border-[#E2E7EB] bg-[#FAFBFC] pl-12 pr-4 text-sm text-[#34343A] outline-none transition placeholder:text-[#98A3AA] focus:border-[#A8BBC9] focus:bg-white focus:ring-0"
                    >
                </div>

                {{-- CATEGORY DROPDOWN --}}
                <div class="relative w-full sm:w-64 sm:flex-none">
                    <select
                        name="category"
                        onchange="this.form.submit()"
                        class="h-12 w-full appearance-none rounded-xl border border-[#E2E7EB] bg-[#FAFBFC] px-4 pr-11 text-sm text-[#52616B] outline-none transition focus:border-[#A8BBC9] focus:bg-white focus:ring-0"
                    >
                        <option value="">All Categories</option>

                        @foreach ($categories as $category)
                            <option
                                value="{{ $category->slug }}"
                                @selected(request('category') == $category->slug)
                            >
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>

                    <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-[#829FB4]">
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            width="17"
                            height="17"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        >
                            <path d="m6 9 6 6 6-6"/>
                        </svg>
                    </div>
                </div>

            </div>
        </form>

        {{-- CATEGORY SHORTCUTS --}}
        <div class="mb-9 flex flex-wrap items-center gap-2.5">

            <a
                href="{{ route('katalog') }}"
                class="rounded-full px-6 py-3 text-xs font-semibold transition sm:text-sm
                {{ !request('category')
                    ? 'bg-[#829FB4] text-white'
                    : 'bg-white text-[#687783] hover:bg-[#DDE5EB]' }}"
            >
                All Collection
            </a>

            @foreach ($categories as $category)
                <a
                    href="{{ route('katalog', array_filter([
                        'category' => $category->slug,
                        'q' => request('q'),
                    ])) }}"
                    class="rounded-full px-6 py-3 text-xs font-medium transition sm:text-sm
                    {{ request('category') == $category->slug
                        ? 'bg-[#829FB4] text-white'
                        : 'bg-white text-[#687783] hover:bg-[#DDE5EB]' }}"
                >
                    {{ $category->name }}
                </a>
            @endforeach

        </div>

        {{-- PRODUCT GRID --}}
        <div class="grid grid-cols-2 gap-4 sm:grid-cols-2 sm:gap-6 lg:grid-cols-3">

            @forelse ($services as $service)

                @php
                    $productImage = $service->image_path
                        ?: ($service->gallery_images[0] ?? null);

                    $imageUrl = $productImage
                        ? (
                            \Illuminate\Support\Str::startsWith($productImage, ['http://', 'https://'])
                                ? $productImage
                                : asset('storage/' . ltrim($productImage, '/'))
                        )
                        : null;
                @endphp

                <a
                    href="{{ route('katalog.show', $service) }}"
                    class="group block overflow-hidden rounded-2xl bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-md"
                >

                    {{-- PRODUCT IMAGE --}}
                    <div class="relative h-56 overflow-hidden bg-[#DDE5EB] sm:h-72 lg:h-80">

                        @if ($imageUrl)
                            <img
                                src="{{ $imageUrl }}"
                                alt="{{ $service->name }}"
                                class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
                                loading="lazy"
                                onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                            >

                            <div
                                class="absolute inset-0 hidden items-center justify-center text-sm text-[#829FB4]"
                            >
                                Sya's Costura
                            </div>
                        @else
                            <div class="flex h-full items-center justify-center text-sm text-[#829FB4]">
                                Sya's Costura
                            </div>
                        @endif

                        <span class="absolute left-3 top-3 rounded-full bg-white/90 px-3 py-2 text-[9px] font-semibold tracking-[0.16em] text-[#687783]">
                            SYA'S COSTURA
                        </span>

                    </div>

                    {{-- PRODUCT DETAILS --}}
                    <div class="p-4 sm:p-5">

                        <p class="text-[10px] font-medium uppercase tracking-[0.2em] text-[#829FB4]">
                            {{ $service->category?->name ?? 'Collection' }}
                        </p>

                        <h2 class="mt-2 line-clamp-2 font-serif text-base font-semibold text-[#34343A] sm:text-lg">
                            {{ $service->name }}
                        </h2>

                        <p class="mt-2 text-xs text-[#89949B]">
                            Mulai dari
                        </p>

                        <p class="mt-1 text-base font-semibold text-[#526F85]">
                            Rp {{ number_format((float) $service->price, 0, ',', '.') }}
                        </p>

                        <div class="mt-5 flex h-11 items-center justify-center rounded-xl bg-[#829FB4] text-[10px] font-semibold tracking-[0.16em] text-white transition group-hover:bg-[#6E8CA2] sm:text-xs">
                            LIHAT DETAIL
                            <span class="ml-2">→</span>
                        </div>

                    </div>
                </a>

            @empty

                <div class="col-span-full rounded-2xl bg-white px-5 py-16 text-center">

                    <h3 class="font-serif text-xl text-[#34343A]">
                        Produk belum ditemukan
                    </h3>

                    <p class="mt-2 text-sm text-[#687783]">
                        Coba kata kunci atau kategori lainnya.
                    </p>

                    <a
                        href="{{ route('katalog') }}"
                        class="mt-6 inline-flex rounded-full bg-[#829FB4] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#6E8CA2]"
                    >
                        Lihat Semua Produk
                    </a>

                </div>

            @endforelse

        </div>

        {{-- PAGINATION --}}
        @if ($services->hasPages())
            <div class="mt-10">
                {{ $services->onEachSide(1)->links() }}
            </div>
        @endif

    </div>
</div>
@endsection
