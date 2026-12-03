@php
    $logo = collect(['png', 'jpg', 'jpeg', 'svg', 'webp'])
        ->map(fn ($e) => "images/logo.$e")
        ->first(fn ($p) => file_exists(public_path($p)));
@endphp
@if ($logo)
    <img src="{{ asset($logo) }}" alt="The Nice Park Rumpin" {{ $attributes->merge(['class' => 'object-contain']) }}>
@else
    <span {{ $attributes->merge(['class' => 'inline-flex items-center justify-center rounded-2xl bg-emerald-600 font-extrabold text-white shadow-lg']) }}>NP</span>
@endif