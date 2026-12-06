@extends('layouts.costura')

@section('title', "Katalog - Sya's Costura")

@section('content')

<div class="w-full min-w-0 px-4 py-8 sm:px-6 lg:px-8">

    {{-- HEADER KATALOG --}}
    <section class="relative isolate w-full overflow-hidden rounded-[30px] bg-[#C8D8E9] px-6 py-12 md:px-12 md:py-16">

        <img
            src="https://images.pexels.com/photos/7147600/pexels-photo-7147600.jpeg?auto=compress&dpr=1&h=750&w=1260"
            alt="Fashion atelier"
            class="absolute inset-0 -z-20 h-full w-full object-cover object-center"
        >

        <div class="absolute inset-0 -z-10 bg-gradient-to-r from-[#DCEAF5]/95 via-[#C9D9EC]/88 to-[#AEBFE0]/78"></div>

        <div class="relative z-10 mx-auto max-w-2xl text-center">

            <p class="text-[11px] font-semibold uppercase tracking-[0.35em] text-[#465C78]">
                Y2K Mood • Your Style, Your Rules
            </p>

            <h1 class="mt-5 font-serif text-3xl font-bold text-[#303847] md:text-5xl">
                The Y2K Collection
            </h1>

            <p class="mt-5 text-sm leading-8 text-[#465467] md:text-base">
                Explore statement pieces, playful silhouettes, and
                modern streetwear inspired by the Y2K era.
                Find your next favorite look at Sya's Costura.
            </p>

        </div>
    </section>


    {{-- INTRO KOLEKSI --}}
    <section class="mt-12 text-center">

        <p class="text-[11px] font-semibold uppercase tracking-[0.25em] text-[#829FB4]">
            Find Your Next Look
        </p>

        <h2 class="mt-2 font-serif text-2xl font-bold text-[#34343A] md:text-3xl">
            Pick Your Main Character Outfit
        </h2>

        <p class="mt-3 text-sm text-[#687783]">
            One collection, endless ways to express your style.
        </p>

    </section>


    {{-- SEARCH DAN FILTER --}}
    <section class="mt-14 w-full min-w-0">

        <div class="flex min-w-0 flex-col gap-5 md:flex-row md:items-end md:justify-between">

            <div>
                <p class="text-[11px] font-semibold uppercase tracking-[0.25em] text-[#829FB4]">
                    Explore the Edit
                </p>

                <h2 class="mt-2 font-serif text-2xl font-bold text-[#34343A] md:text-3xl">
                    All Outfit Collection
                </h2>
            </div>

            {{-- SEARCH --}}
            <form
                method="GET"
                action="{{ route('katalog') }}"
                class="flex w-full min-w-0 gap-2 md:max-w-md"
            >

                @if(request('category'))
                    <input
                        type="hidden"
                        name="category"
                        value="{{ request('category') }}"
                    >
                @endif

                <input
                    type="text"
                    name="q"
                    value="{{ request('q') }}"
                    placeholder="Cari outfit favoritmu..."
                    class="min-w-0 flex-1 rounded-full border border-[#D5DEE5] bg-white px-5 py-3.5 text-sm text-[#34343A] outline-none transition placeholder:text-[#8997A2] focus:border-[#829FB4] focus:ring-2 focus:ring-[#829FB4]/15"
                >

                <button
                    type="submit"
                    class="shrink-0 rounded-full bg-[#829FB4] px-7 py-3.5 text-sm font-semibold text-white transition hover:bg-[#6E8CA2]"
                >
                    Cari
                </button>

            </form>

        </div>


        {{-- FILTER JENIS OUTFIT --}}
        <div class="mt-7 flex flex-wrap gap-3">

            <a
                href="{{ route('katalog', request()->except('category', 'page')) }}"
                class="rounded-full px-6 py-2.5 text-xs font-semibold transition
                {{ !request('category')
                    ? 'bg-[#34343A] text-white shadow-sm'
                    : 'border border-[#D5DEE5] bg-white text-[#536D80] hover:bg-[#EAF2F6]' }}"
            >
                All Outfits
            </a>

            @foreach($categories as $c)

                <a
                    href="{{ route('katalog', array_merge(request()->except('page'), ['category' => $c->slug])) }}"
                    class="rounded-full px-6 py-2.5 text-xs font-semibold transition
                    {{ request('category') === $c->slug
                        ? 'bg-[#34343A] text-white shadow-sm'
                        : 'border border-[#D5DEE5] bg-white text-[#536D80] hover:bg-[#EAF2F6]' }}"
                >
                    {{ $c->name }}
                </a>

            @endforeach

        </div>

    </section>


    {{-- PRODUCT GRID --}}
    <section class="mt-10 w-full min-w-0">

        <div class="mb-6 flex items-center justify-between">
            <p class="text-xs text-[#687783]">
                Menampilkan {{ $services->total() }} produk
            </p>
        </div>

        <div class="grid w-full min-w-0 grid-cols-1 items-stretch gap-6 sm:grid-cols-2 lg:grid-cols-3">

            @forelse($services as $service)

                <div class="h-full min-w-0">
                    @include('catalog._card', ['service' => $service])
                </div>

            @empty

                <div class="col-span-full rounded-[28px] border border-[#D5DEE5] bg-white px-6 py-16 text-center">

                    <div class="text-5xl text-[#829FB4]">
                        ✦
                    </div>

                    <h3 class="mt-5 font-serif text-2xl font-bold text-[#34343A]">
                        @if(request('q'))
                            Outfit Tidak Ditemukan
                        @else
                            Collection Coming Soon
                        @endif
                    </h3>

                    <p class="mx-auto mt-3 max-w-md text-sm leading-7 text-[#687783]">
                        @if(request('q'))
                            Coba gunakan kata kunci pencarian yang berbeda.
                        @else
                            Kami sedang menyiapkan pilihan outfit terbaru
                            untuk melengkapi fashion era kamu.
                        @endif
                    </p>

                    <a
                        href="{{ route('katalog') }}"
                        class="mt-7 inline-block rounded-full bg-[#829FB4] px-7 py-3 text-sm font-semibold text-white transition hover:bg-[#6E8CA2]"
                    >
                        Lihat Semua Outfit
                    </a>

                </div>

            @endforelse

        </div>


        {{-- PAGINATION --}}
        @if($services->hasPages())
            <div class="mt-12">
               {{ $services->links('vendor.pagination.y2k') }}
            </div>
        @endif

    </section>


    {{-- CLOSING BANNER --}}
    <section class="relative isolate my-20 w-full overflow-hidden rounded-[30px] px-6 py-14 text-center text-white md:px-12 md:py-16">

        <img
            src="https://images.pexels.com/photos/7147646/pexels-photo-7147646.jpeg?auto=compress&cs=tinysrgb&w=1600"
            alt="Penjahit sedang menjahit kain di atelier"
            class="absolute inset-0 -z-20 h-full w-full object-cover object-center"
            loading="lazy"
        >

        <div class="absolute inset-0 -z-10 bg-gradient-to-r from-[#252B31]/90 via-[#35434D]/85 to-[#252B31]/90"></div>

        <div class="relative z-10">

            <p class="text-[11px] font-semibold uppercase tracking-[0.35em] text-[#B7D0E0]">
                Made Especially for You
            </p>

            <h2 class="mt-5 font-serif text-2xl font-bold text-white md:text-4xl">
                Your Style. Your Own Era.
            </h2>

            <p class="mx-auto mt-4 max-w-xl text-sm leading-8 text-white/85">
                Temukan outfit yang mencerminkan gaya dan kepribadianmu.
                Pilih model favorit dan wujudkan melalui Sya's Costura.
            </p>

            <a
                href="{{ route('katalog') }}"
                class="mt-8 inline-block rounded-full bg-[#EAF2F6] px-8 py-3.5 text-sm font-semibold text-[#34343A] transition hover:-translate-y-1 hover:bg-[#D5E4ED]"
            >
                Explore Collection
            </a>

        </div>

    </section>

</div>

@endsection
