<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $product->name }} - The Nice Park Rumpin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-800">
    <nav class="flex items-center justify-between bg-white px-6 py-4 shadow-sm">
        <a href="{{ route('catalog.index') }}" class="text-lg font-semibold text-emerald-700">The Nice Park Rumpin</a>
        <div class="flex gap-4 text-sm">
            @auth
                <a href="{{ route('dashboard') }}">Pesanan Saya</a>
            @else
                <a href="{{ route('login') }}">Masuk</a>
                <a href="{{ route('register') }}">Daftar</a>
            @endauth
        </div>
    </nav>

    <main class="mx-auto max-w-4xl px-6 py-10">
        <a href="{{ route('catalog.index') }}" class="text-sm text-emerald-700">&larr; Kembali ke katalog</a>

        <div class="mt-4 overflow-hidden rounded-xl bg-white shadow">
            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="h-72 w-full object-cover">
            <div class="p-6">
                <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-medium text-emerald-700">
                    {{ $product->type === 'ticket' ? 'Tiket Umum' : 'Paket Sekolah' }}
                </span>
                <h1 class="mt-3 text-3xl font-bold">{{ $product->name }}</h1>
                <p class="mt-2 text-2xl font-bold text-emerald-600">Rp {{ number_format($product->price, 0, ',', '.') }}
                    <span class="text-sm font-normal text-gray-500">/ orang</span>
                </p>

                <p class="mt-4 text-gray-700">{{ $product->description }}</p>

                @if ($product->min_participants)
                    <p class="mt-3 text-sm text-gray-600">Minimal {{ $product->min_participants }} peserta.</p>
                @endif

                @if ($product->terms)
                    <h2 class="mt-6 font-semibold">Ketentuan Kunjungan</h2>
                    <p class="mt-1 whitespace-pre-line text-sm text-gray-600">{{ $product->terms }}</p>
                @endif

                <div class="mt-8">
                    @guest
                        <a href="{{ route('login') }}" class="inline-block rounded-lg bg-emerald-600 px-6 py-3 font-semibold text-white hover:bg-emerald-700">
                            Masuk untuk memesan
                        </a>
                    @else
                        @if ($product->type === 'ticket')
                            <a href="{{ route('orders.create', $product) }}" class="inline-block rounded-lg bg-emerald-600 px-6 py-3 font-semibold text-white hover:bg-emerald-700">
                                Pesan Tiket
                            </a>
                        @else
                            <a href="{{ route('school-submissions.create', $product) }}" class="inline-block rounded-lg bg-emerald-600 px-6 py-3 font-semibold text-white hover:bg-emerald-700">
                                Ajukan Kunjungan Sekolah
                            </a>
                        @endif
                    @endguest
                </div>
            </div>
        </div>
    </main>
</body>
</html>
