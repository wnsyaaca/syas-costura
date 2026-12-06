@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex items-center px-1 pt-1 border-b-2 border-[#829FB4] text-sm font-medium leading-5 text-[#34343A] focus:outline-none focus:border-[#6E8CA2] transition duration-150 ease-in-out'
            : 'inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium leading-5 text-[#687783] hover:text-[#536D80] hover:border-[#D5DEE5] focus:outline-none focus:text-[#536D80] focus:border-[#D5DEE5] transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
