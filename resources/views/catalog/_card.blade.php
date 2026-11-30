<a href="{{ route('catalog.show', $product) }}"
   class="block overflow-hidden rounded-xl bg-white shadow transition hover:shadow-lg">
    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="h-44 w-full object-cover">
    <div class="p-4">
        <h3 class="font-semibold">{{ $product->name }}</h3>
        <p class="mt-1 line-clamp-2 text-sm text-gray-600">{{ $product->description }}</p>
        <p class="mt-3 font-bold text-emerald-600">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
        @if ($product->min_participants)
            <p class="text-xs text-gray-500">Minimal {{ $product->min_participants }} peserta</p>
        @endif
    </div>
</a>
