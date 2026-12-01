@props(['active'])

@php
$classes = ($active ?? false)
    ? 'block w-full rounded-xl bg-emerald-100 px-4 py-2 text-start text-base font-bold text-emerald-800 focus:outline-none'
    : 'block w-full rounded-xl px-4 py-2 text-start text-base font-medium text-gray-600 transition hover:bg-gray-100 focus:outline-none';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</a>
