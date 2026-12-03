<x-app-layout>
    <div class="mx-auto max-w-4xl px-4 py-8 sm:px-6 lg:px-8">
        <a href="{{ route('catalog.index') }}" class="text-sm font-semibold text-emerald-700">&larr; Kembali ke katalog</a>

        <div class="card mt-4 overflow-hidden">
            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="h-72 w-full object-cover">
            <div class="p-8">
                <span class="inline-block rounded-full bg-emerald-100 px-3 py-1 text-xs font-bold text-emerald-800">
                    {{ $product->type === 'ticket' ? 'Tiket Umum' : 'Paket Sekolah' }}
                </span>
                <h1 class="mt-3 text-3xl font-extrabold text-emerald-950">{{ $product->name }}</h1>
                <p class="mt-2 text-2xl font-extrabold text-emerald-600">
                    Rp {{ number_format($product->price, 0, ',', '.') }}
                    <span class="text-sm font-normal text-gray-500">/ orang</span>
                </p>
                <p class="mt-4 text-gray-700">{{ $product->description }}</p>

                @if ($product->min_participants)
                    <p class="mt-3 text-sm text-gray-600">Minimal {{ $product->min_participants }} peserta.</p>
                @endif

                @if ($product->terms)
                    <h2 class="mt-6 font-bold text-emerald-950">Ketentuan Kunjungan</h2>
                    <p class="mt-1 whitespace-pre-line text-sm text-gray-600">{{ $product->terms }}</p>
                @endif

                <div class="mt-8">
                    @guest
                        <a href="{{ route('login') }}" class="btn btn-primary">Masuk untuk memesan</a>
                    @else
                        @if ($product->type === 'ticket')
                            <a href="{{ route('orders.create', $product) }}" class="btn btn-primary">Pesan Tiket</a>
                        @else
                            <a href="{{ route('school-submissions.create', $product) }}" class="btn btn-primary">Ajukan Kunjungan Sekolah</a>
                        @endif
                    @endguest
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
