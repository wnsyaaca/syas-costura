@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination Navigation"
        class="mt-10 flex items-center justify-center">

        <div class="flex items-center justify-center gap-2 sm:gap-3">

            {{-- TOMBOL SEBELUMNYA --}}
            @if ($paginator->onFirstPage())
                <span
                    aria-disabled="true"
                    aria-label="Previous"
                    class="flex h-10 w-10 cursor-not-allowed items-center justify-center rounded-full border border-[#DDE5EB] bg-[#F1F5F8] text-sm text-[#B7C3CC] opacity-70"
                >
                    &lsaquo;
                </span>
            @else
                <a
                    href="{{ $paginator->previousPageUrl() }}"
                    rel="prev"
                    aria-label="Previous"
                    class="flex h-10 w-10 items-center justify-center rounded-full border border-[#D5DEE5] bg-white text-lg text-[#687783] shadow-sm transition duration-200 hover:-translate-y-0.5 hover:border-[#B7D0E0] hover:bg-[#EAF2F6] hover:text-[#536D80]"
                >
                    &lsaquo;
                </a>
            @endif

            {{-- NOMOR HALAMAN --}}
            @foreach ($elements as $element)

                {{-- THREE DOTS --}}
                @if (is_string($element))
                    <span
                        aria-disabled="true"
                        class="flex h-10 w-10 items-center justify-center text-sm text-[#82909A]"
                    >
                        {{ $element }}
                    </span>
                @endif

                {{-- LINK HALAMAN --}}
                @if (is_array($element))
                    @foreach ($element as $page => $url)

                        @if ($page == $paginator->currentPage())
                            <span
                                aria-current="page"
                                class="flex h-10 w-10 items-center justify-center rounded-full border border-[#B7D0E0] bg-[#B7D0E0] text-sm font-bold text-[#34343A] shadow-sm"
                            >
                                {{ $page }}
                            </span>
                        @else
                            <a
                                href="{{ $url }}"
                                class="flex h-10 w-10 items-center justify-center rounded-full border border-[#D5DEE5] bg-white text-sm font-medium text-[#536D80] shadow-sm transition duration-200 hover:-translate-y-0.5 hover:border-[#B7D0E0] hover:bg-[#EAF2F6] hover:text-[#34343A]"
                            >
                                {{ $page }}
                            </a>
                        @endif

                    @endforeach
                @endif

            @endforeach

            {{-- TOMBOL BERIKUTNYA --}}
            @if ($paginator->hasMorePages())
                <a
                    href="{{ $paginator->nextPageUrl() }}"
                    rel="next"
                    aria-label="Next"
                    class="flex h-10 w-10 items-center justify-center rounded-full border border-[#D5DEE5] bg-white text-lg text-[#687783] shadow-sm transition duration-200 hover:-translate-y-0.5 hover:border-[#B7D0E0] hover:bg-[#EAF2F6] hover:text-[#536D80]"
                >
                    &rsaquo;
                </a>
            @else
                <span
                    aria-disabled="true"
                    aria-label="Next"
                    class="flex h-10 w-10 cursor-not-allowed items-center justify-center rounded-full border border-[#DDE5EB] bg-[#F1F5F8] text-lg text-[#B7C3CC] opacity-70"
                >
                    &rsaquo;
                </span>
            @endif

        </div>
    </nav>
@endif
