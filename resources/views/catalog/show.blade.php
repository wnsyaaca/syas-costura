@extends('layouts.costura')

@section('title', $service->name . " - Sya's Costura")

@section('content')

@php
    /*
    |--------------------------------------------------------------------------
    | GALERI FOTO PRODUK
    |--------------------------------------------------------------------------
    */

    $galleryImages = [];
    $imageAlt = $service->name . " - Sya's Costura";

    $formatImageUrl = function ($image) {
        if (empty($image)) {
            return null;
        }

        $image = trim($image);

        if (preg_match('/^https?:\/\//i', $image)) {
            return $image;
        }

        if (str_starts_with($image, 'storage/')) {
            return asset($image);
        }

        return asset('storage/' . ltrim($image, '/'));
    };

    if (!empty($service->image_path)) {
        $mainImage = $formatImageUrl($service->image_path);

        if ($mainImage) {
            $galleryImages[] = $mainImage;
        }
    }

    foreach (($service->gallery_images ?? []) as $image) {
        $formattedImage = $formatImageUrl($image);

        if ($formattedImage) {
            $galleryImages[] = $formattedImage;
        }
    }

    $galleryImages = array_values(array_unique($galleryImages));

    $colors = $service->available_colors ?? [];

    $sizes = $service->standard_sizes ?: [
        'S', 'M', 'L', 'XL', 'XXL'
    ];

    $measurementFields = [
        'chest' => 'Lingkar Dada',
        'waist' => 'Lingkar Pinggang',
        'hip' => 'Lingkar Pinggul',
        'shoulder' => 'Lebar Bahu',
        'length' => 'Panjang Baju',
        'sleeve' => 'Panjang Lengan',
    ];
@endphp

<div class="min-h-screen bg-[#E8EDF1] py-6 sm:py-7">

    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

        {{-- KEMBALI --}}
        <a
            href="{{ route('katalog') }}"
            class="inline-flex items-center gap-2 text-sm text-[#687783] transition hover:text-[#536D80]"
        >
            ← Kembali ke Katalog
        </a>

        <div class="mt-5 grid grid-cols-1 items-start gap-7 lg:grid-cols-2 lg:gap-10">

            {{-- GALERI FOTO --}}
            <div>

                <div class="relative">

                    <div
                        class="relative overflow-hidden rounded-[28px] bg-[#DDE5EB]"
                        style="aspect-ratio: 4 / 5;"
                    >

                        @if(count($galleryImages) > 0)

                            <img
                                id="mainProductImage"
                                src="{{ $galleryImages[0] }}"
                                alt="{{ $imageAlt }}"
                                class="h-full w-full object-cover transition-opacity duration-300"
                            >

                            @if(count($galleryImages) > 1)

                                <div class="absolute bottom-4 right-4 rounded-full bg-[#34343A]/75 px-4 py-2 text-xs font-medium text-white backdrop-blur-sm">
                                    <span id="currentImageNumber">1</span>
                                    / {{ count($galleryImages) }}
                                </div>

                                <button
                                    type="button"
                                    onclick="changeSlide(-1)"
                                    aria-label="Foto sebelumnya"
                                    class="absolute left-3 top-1/2 flex h-11 w-11 -translate-y-1/2 items-center justify-center rounded-full bg-white/90 text-xl text-[#536D80] shadow-lg transition hover:bg-white"
                                >
                                    &#10094;
                                </button>

                                <button
                                    type="button"
                                    onclick="changeSlide(1)"
                                    aria-label="Foto berikutnya"
                                    class="absolute right-3 top-1/2 flex h-11 w-11 -translate-y-1/2 items-center justify-center rounded-full bg-white/90 text-xl text-[#536D80] shadow-lg transition hover:bg-white"
                                >
                                    &#10095;
                                </button>

                            @endif

                        @else

                            <div class="flex h-full w-full flex-col items-center justify-center">

                                <span class="text-6xl text-[#829FB4]">✂</span>

                                <p class="mt-4 font-serif text-2xl text-[#536D80]">
                                    Sya's Costura
                                </p>

                                <p class="mt-2 text-sm text-[#687783]">
                                    Foto produk belum tersedia
                                </p>

                            </div>

                        @endif

                    </div>

                    {{-- THUMBNAIL --}}
                    @if(count($galleryImages) > 1)

                        <div
                            id="thumbnailContainer"
                            class="mt-3 flex gap-3 overflow-x-auto pb-2"
                        >

                            @foreach($galleryImages as $index => $image)

                                <button
                                    type="button"
                                    onclick="goToSlide({{ $index }})"
                                    data-thumbnail="{{ $index }}"
                                    class="h-24 w-20 flex-shrink-0 overflow-hidden rounded-xl border-2 transition {{ $index === 0 ? 'border-[#829FB4]' : 'border-transparent opacity-70 hover:opacity-100' }}"
                                >

                                    <img
                                        src="{{ $image }}"
                                        alt="Foto {{ $index + 1 }} {{ $service->name }}"
                                        class="h-full w-full object-cover"
                                        loading="lazy"
                                    >

                                </button>

                            @endforeach

                        </div>

                        <p class="mt-1 text-center text-xs text-[#82909A]">
                            Geser foto atau pilih gambar kecil untuk melihat koleksi
                        </p>

                    @endif

                </div>

            </div>

            {{-- INFORMASI PRODUK --}}
            <div>

                @if(!empty($service->series))
                    <p class="text-xs font-semibold uppercase tracking-[0.3em] text-[#829FB4]">
                        {{ $service->series }}
                    </p>
                @endif

                <p class="mt-1.5 text-xs font-semibold uppercase tracking-[0.3em] text-[#829FB4]">
                    {{ $service->category->name ?? 'Our Collection' }}
                </p>

                <h1 class="mt-2 font-serif text-3xl font-bold leading-tight text-[#34343A] md:text-4xl">
                    {{ $service->name }}
                </h1>

                <p class="mt-3 text-2xl font-semibold text-[#536D80]">
                    Rp {{ number_format($service->price, 0, ',', '.') }}
                </p>

                <p class="mt-1 text-xs text-[#82909A]">
                    Harga produk
                </p>

                <div class="my-5 border-t border-[#D5DEE5]"></div>

                {{-- DESKRIPSI --}}
                <div>

                    <h2 class="font-semibold text-[#34343A]">
                        Deskripsi Produk
                    </h2>

                    <p class="mt-2 text-sm leading-7 text-[#687783]">
                        {{ $service->description ?: "Koleksi pilihan dari Sya's Costura yang dirancang dengan perhatian pada detail dan kenyamanan." }}
                    </p>

                </div>

                {{-- KEBUTUHAN BAHAN --}}
                <div class="mt-5 rounded-2xl bg-[#DDE7EE] p-4">

                    <p class="text-xs uppercase tracking-wider text-[#536D80]">
                        Estimasi kebutuhan bahan
                    </p>

                    <p class="mt-1.5 font-semibold text-[#34343A]">
                        {{ $service->fabric_need_meter ?? 0 }} meter
                    </p>

                </div>

                {{-- FORM KERANJANG --}}
                <form
                    action="{{ route('cart.store', $service->id) }}"
                    method="POST"
                    class="mt-6"
                >

                    @csrf

                    {{-- PILIH WARNA --}}
                    <div>

                        <label class="block text-sm font-semibold text-[#34343A]">
                            Pilih Warna
                        </label>

                        @if(count($colors) > 0)

                            <select
                                name="color"
                                class="mt-2 w-full rounded-xl border border-[#D5DEE5] bg-white px-4 py-3 text-sm text-[#536D80] outline-none focus:border-[#829FB4]"
                            >

                                <option value="">
                                    Pilih warna
                                </option>

                                @foreach($colors as $color)

                                    <option
                                        value="{{ $color }}"
                                        {{ old('color') == $color ? 'selected' : '' }}
                                    >
                                        {{ $color }}
                                    </option>

                                @endforeach

                            </select>

                        @else

                            <p class="mt-2 text-sm text-[#82909A]">
                                Pilihan warna belum ditambahkan untuk produk ini.
                            </p>

                            <input type="hidden" name="color" value="">

                        @endif

                        @error('color')
                            <p class="mt-2 text-xs text-red-600">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>

                    {{-- PILIH UKURAN --}}
                    <div class="mt-5">

                        <label class="block text-sm font-semibold text-[#34343A]">
                            Pilihan Ukuran
                        </label>

                        <div class="mt-2 grid grid-cols-2 gap-3">

                            <label class="cursor-pointer">

                                <input
                                    type="radio"
                                    name="size_type"
                                    value="standard"
                                    class="peer sr-only"
                                    {{ old('size_type', 'standard') === 'standard' ? 'checked' : '' }}
                                    onchange="toggleCustomSize()"
                                >

                                <div class="rounded-xl border border-[#D5DEE5] bg-white p-4 text-center text-sm text-[#536D80] transition peer-checked:border-[#829FB4] peer-checked:bg-[#EAF2F6] peer-checked:font-semibold">
                                    Ukuran Standar
                                </div>

                            </label>

                            @if($service->allow_custom_size)

                                <label class="cursor-pointer">

                                    <input
                                        type="radio"
                                        name="size_type"
                                        value="custom"
                                        class="peer sr-only"
                                        {{ old('size_type') === 'custom' ? 'checked' : '' }}
                                        onchange="toggleCustomSize()"
                                    >

                                    <div class="rounded-xl border border-[#D5DEE5] bg-white p-4 text-center text-sm text-[#536D80] transition peer-checked:border-[#829FB4] peer-checked:bg-[#EAF2F6] peer-checked:font-semibold">
                                        Custom Size
                                    </div>

                                </label>

                            @endif

                        </div>

                        {{-- UKURAN STANDAR --}}
                        <div id="standardSizeSection" class="mt-4">

                            <label class="block text-sm text-[#536D80]">
                                Pilih ukuran
                            </label>

                            <div class="mt-2 flex flex-wrap gap-3">

                                @foreach($sizes as $size)

                                    <label class="cursor-pointer">

                                        <input
                                            type="radio"
                                            name="size_label"
                                            value="{{ $size }}"
                                            class="peer sr-only"
                                            {{ old('size_label') == $size ? 'checked' : '' }}
                                        >

                                        <div class="flex h-12 min-w-12 items-center justify-center rounded-lg border border-[#D5DEE5] bg-white px-4 text-sm text-[#536D80] transition peer-checked:border-[#829FB4] peer-checked:bg-[#829FB4] peer-checked:text-white">
                                            {{ $size }}
                                        </div>

                                    </label>

                                @endforeach

                            </div>

                            @error('size_label')
                                <p class="mt-2 text-xs text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror

                        </div>

                        {{-- UKURAN CUSTOM --}}
                        @if($service->allow_custom_size)

                            <div id="customSizeSection" class="mt-4 hidden">

                                <div class="rounded-2xl border border-[#D5DEE5] bg-white p-5">

                                    <h3 class="font-serif text-xl text-[#34343A]">
                                        Ukuran Badan Custom
                                    </h3>

                                    <p class="mt-2 text-xs leading-6 text-[#82909A]">
                                        Masukkan ukuran badan dalam satuan centimeter (cm).
                                    </p>

                                    <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">

                                        @foreach($measurementFields as $field => $label)

                                            <div>

                                                <label class="text-xs font-medium text-[#536D80]">
                                                    {{ $label }}
                                                </label>

                                                <div class="relative mt-2">

                                                    <input
                                                        type="number"
                                                        step="0.1"
                                                        min="1"
                                                        max="300"
                                                        name="custom_measurements[{{ $field }}]"
                                                        value="{{ old('custom_measurements.' . $field) }}"
                                                        placeholder="Contoh: 90"
                                                        class="w-full rounded-xl border border-[#D5DEE5] bg-[#F1F5F8] px-4 py-3 pr-12 text-sm outline-none focus:border-[#829FB4]"
                                                    >

                                                    <span class="absolute right-4 top-1/2 -translate-y-1/2 text-xs text-[#82909A]">
                                                        cm
                                                    </span>

                                                </div>

                                            </div>

                                        @endforeach

                                    </div>

                                    @error('custom_measurements.*')
                                        <p class="mt-3 text-xs text-red-600">
                                            {{ $message }}
                                        </p>
                                    @enderror

                                </div>

                            </div>

                        @endif

                        @error('size_type')
                            <p class="mt-2 text-xs text-red-600">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>

                    {{-- JUMLAH --}}
                    <div class="mt-5">

                        <label
                            for="quantity"
                            class="block text-sm font-semibold text-[#34343A]"
                        >
                            Jumlah Produk
                        </label>

                        <input
                            id="quantity"
                            type="number"
                            name="quantity"
                            min="1"
                            max="20"
                            value="{{ old('quantity', 1) }}"
                            required
                            class="mt-2 w-28 rounded-xl border border-[#D5DEE5] bg-white px-4 py-3 text-center text-sm text-[#536D80] outline-none focus:border-[#829FB4]"
                        >

                        @error('quantity')
                            <p class="mt-2 text-xs text-red-600">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>

                    {{-- TOMBOL --}}
                    <div class="mt-6 space-y-3">

                        <button
                            type="submit"
                            class="flex w-full items-center justify-center gap-3 rounded-full bg-[#829FB4] px-8 py-4 text-sm font-semibold text-white shadow-sm transition hover:-translate-y-0.5 hover:bg-[#6E8CA2]"
                        >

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
                                <path d="M6 7h12l1 13H5L6 7Z"/>
                                <path d="M9 9V6a3 3 0 0 1 6 0v3"/>
                            </svg>

                            Tambah ke Keranjang

                        </button>

                        <a
                            href="https://wa.me/6281266649126"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="block w-full rounded-full border border-[#829FB4] px-8 py-4 text-center text-sm font-semibold text-[#536D80] transition hover:bg-[#EAF2F6]"
                        >
                            Konsultasi via WhatsApp
                        </a>

                    </div>

                </form>

            </div>

        </div>

    </div>

</div>

{{-- JAVASCRIPT GALERI DAN UKURAN --}}

<script>
    const productImages = @json($galleryImages);

    let currentSlide = 0;

    function updateSlide() {
        const mainImage = document.getElementById('mainProductImage');
        const currentNumber = document.getElementById('currentImageNumber');

        if (!mainImage || productImages.length === 0) {
            return;
        }

        mainImage.style.opacity = '0.35';

        const nextImage = new Image();

        nextImage.onload = function () {
            mainImage.src = productImages[currentSlide];
            mainImage.style.opacity = '1';
        };

        nextImage.onerror = function () {
            mainImage.style.opacity = '1';
        };

        nextImage.src = productImages[currentSlide];

        if (currentNumber) {
            currentNumber.textContent = currentSlide + 1;
        }

        document.querySelectorAll('[data-thumbnail]').forEach((thumbnail, index) => {
            if (index === currentSlide) {
                thumbnail.classList.add('border-[#829FB4]');
                thumbnail.classList.remove('border-transparent', 'opacity-70');
            } else {
                thumbnail.classList.remove('border-[#829FB4]');
                thumbnail.classList.add('border-transparent', 'opacity-70');
            }
        });

        const activeThumbnail = document.querySelector(
            `[data-thumbnail="${currentSlide}"]`
        );

        if (activeThumbnail) {
            activeThumbnail.scrollIntoView({
                behavior: 'smooth',
                block: 'nearest',
                inline: 'center'
            });
        }
    }

    function changeSlide(direction) {
        if (productImages.length <= 1) return;

        currentSlide += direction;

        if (currentSlide >= productImages.length) {
            currentSlide = 0;
        }

        if (currentSlide < 0) {
            currentSlide = productImages.length - 1;
        }

        updateSlide();
    }

    function goToSlide(index) {
        if (index < 0 || index >= productImages.length) return;

        currentSlide = index;
        updateSlide();
    }

    function toggleCustomSize() {
        const selected = document.querySelector(
            'input[name="size_type"]:checked'
        );

        const standardSection = document.getElementById(
            'standardSizeSection'
        );

        const customSection = document.getElementById(
            'customSizeSection'
        );

        if (!selected) return;

        const isCustom = selected.value === 'custom';

        if (standardSection) {
            standardSection.classList.toggle('hidden', isCustom);

            standardSection.querySelectorAll('input').forEach(input => {
                input.disabled = isCustom;
                input.required = !isCustom;
            });
        }

        if (customSection) {
            customSection.classList.toggle('hidden', !isCustom);

            customSection.querySelectorAll('input').forEach(input => {
                input.disabled = !isCustom;
                input.required = isCustom;
            });
        }
    }

    document.addEventListener('DOMContentLoaded', function () {

        const mainImage = document.getElementById('mainProductImage');

        if (mainImage) {
            let startX = 0;

            mainImage.addEventListener('touchstart', function (event) {
                startX = event.changedTouches[0].screenX;
            }, { passive: true });

            mainImage.addEventListener('touchend', function (event) {
                const endX = event.changedTouches[0].screenX;
                const distance = endX - startX;

                if (Math.abs(distance) > 50) {
                    changeSlide(distance < 0 ? 1 : -1);
                }
            }, { passive: true });
        }

        toggleCustomSize();
    });
</script>

@endsection
