@php
    $message = "Halo Sya's Costura! 👋\n\nSaya mengunjungi website Sya's Costura dan ingin konsultasi mengenai layanan jahit.\n\nBoleh saya mendapatkan informasi lebih lanjut mengenai model pakaian, pilihan bahan, ukuran, dan estimasi harga?\n\nTerima kasih! 💙";

    $whatsappUrl = 'https://wa.me/6281266649126?text=' . urlencode($message);
@endphp

<a href="{{ $whatsappUrl }}"
   target="_blank"
   rel="noopener noreferrer"
   aria-label="Chat WhatsApp Sya's Costura"
   class="wa-float fixed bottom-6 right-6 z-50 flex items-center rounded-full bg-[#829FB4] text-white shadow-xl transition-all duration-500 ease-in-out hover:bg-[#6E8CA2] hover:-translate-y-1 group"
   style="width: 58px; height: 58px; overflow: hidden;">

    <span class="flex h-[58px] w-[58px] min-w-[58px] items-center justify-center">
        <svg xmlns="http://www.w3.org/2000/svg"
             viewBox="0 0 24 24"
             fill="currentColor"
             class="h-7 w-7">
            <path d="M20.52 3.48A11.86 11.86 0 0 0 12.08 0C5.47 0 .1 5.37.1 11.98c0 2.11.55 4.17 1.6 5.98L0 24l6.2-1.63a11.9 11.9 0 0 0 5.88 1.55h.01c6.61 0 11.98-5.37 11.99-11.98a11.9 11.9 0 0 0-3.56-8.46ZM12.09 21.9h-.01a9.9 9.9 0 0 1-5.04-1.38l-.36-.21-3.68.97.98-3.59-.23-.37a9.9 9.9 0 0 1-1.52-5.34c0-5.47 4.45-9.92 9.93-9.92a9.85 9.85 0 0 1 7.02 2.91 9.85 9.85 0 0 1 2.9 7.03c-.01 5.47-4.46 9.9-9.99 9.9Zm5.45-7.42c-.3-.15-1.78-.88-2.05-.98-.27-.1-.47-.15-.67.15-.2.3-.77.98-.94 1.18-.17.2-.35.23-.65.08-.3-.15-1.27-.47-2.42-1.5-.9-.8-1.5-1.79-1.67-2.09-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.61-.92-2.21-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.08-.79.37-.27.3-1.04 1.02-1.04 2.48s1.07 2.87 1.22 3.07c.15.2 2.1 3.2 5.08 4.48.71.3 1.27.49 1.7.62.72.23 1.37.2 1.89.12.58-.09 1.78-.73 2.03-1.43.25-.7.25-1.3.17-1.43-.07-.13-.27-.2-.57-.35Z"/>
        </svg>
    </span>

    <span class="wa-text whitespace-nowrap pr-5 opacity-0 transition-all duration-300">
        <span class="block text-sm font-bold">Chat with us</span>
        <span class="block text-[10px] text-white/75">Sya's Costura</span>
    </span>

</a>

<style>
    .wa-float {
        width: 58px !important;
    }

    .wa-float:hover {
        width: 190px !important;
    }

    .wa-float:hover .wa-text {
        opacity: 1;
        transition-delay: 100ms;
    }

    @media (hover: none) {
        .wa-float {
            width: 58px !important;
        }

        .wa-float:focus-visible {
            width: 190px !important;
        }
    }
</style>
