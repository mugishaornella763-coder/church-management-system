@props(['active' => false, 'href' => '#'])

@php
$classes = ($active ?? false)
    ? 'flex items-center px-3 py-2.5 rounded-lg text-sm font-medium transition-colors duration-150 bg-navy-800 text-white shadow-sm'
    : 'flex items-center px-3 py-2.5 rounded-lg text-sm font-medium transition-colors duration-150 text-navy-300 hover:text-white hover:bg-navy-800/50';
@endphp

<a {{ $attributes->merge(['href' => $href])->class($classes) }}>
    {{ $slot }}
</a>
