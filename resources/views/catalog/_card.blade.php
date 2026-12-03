<a href="{{ route('catalog.show', $product) }}" class="card block overflow-hidden transition hover:-translate-y-1 hover:shadow-2xl">
    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="h-48 w-full object-cover">
    <div class="p-5">
        <h3 class="text-lg font-bold text-emerald-950">{{ $product->name }}</h3>
        <p class="mt-1 line-clamp-2 text-sm text-gray-600">{{ $product->description }}</p>
        <p class="mt-4 text-xl font-extrabold text-emerald-600">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
        @if ($product->min_participants)
            <p class="text-xs text-gray-500">Minimal {{ $product->min_participants }} peserta</p>
        @endif
    </div>
</a>
