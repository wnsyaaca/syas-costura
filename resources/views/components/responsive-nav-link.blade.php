@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full ps-3 pe-4 py-2 border-l-4 border-[#829FB4] text-start text-base font-medium text-[#536D80] bg-[#EAF2F6] focus:outline-none focus:text-[#34343A] focus:bg-[#DDE5EB] focus:border-[#6E8CA2] transition duration-150 ease-in-out'
            : 'block w-full ps-3 pe-4 py-2 border-l-4 border-transparent text-start text-base font-medium text-[#687783] hover:text-[#34343A] hover:bg-[#EAF2F6] hover:border-[#D5DEE5] focus:outline-none focus:text-[#34343A] focus:bg-[#EAF2F6] focus:border-[#D5DEE5] transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>