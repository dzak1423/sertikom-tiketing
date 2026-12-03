@props(['product', 'src' => null])

@php $url = $src ?? $product->image_url; @endphp

@if ($url)
    <img src="{{ $url }}" alt="{{ $product->name }}" {{ $attributes->merge(['class' => 'object-cover']) }}>
@else
    <div {{ $attributes->merge(['class' => 'flex flex-col items-center justify-center gap-2 bg-emerald-100 text-emerald-700']) }} role="img" aria-label="{{ $product->name }} (belum ada gambar)">
        <svg class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.41a2.25 2.25 0 013.182 0l2.909 2.91m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z"/></svg>
        <span class="text-xs font-semibold">Belum ada gambar</span>
    </div>
@endif
