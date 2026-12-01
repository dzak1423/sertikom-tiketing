@props(['active'])

@php
$classes = ($active ?? false)
    ? 'rounded-full bg-emerald-100 px-4 py-2 text-sm font-bold text-emerald-800 transition focus:outline-none'
    : 'rounded-full px-4 py-2 text-sm font-medium text-gray-600 transition hover:bg-gray-100 focus:outline-none';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</a>
