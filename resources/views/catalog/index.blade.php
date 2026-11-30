<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>The Nice Park Rumpin - Tiket dan Paket Sekolah</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-800">

    {{-- Navigasi --}}
    <nav class="absolute inset-x-0 top-0 z-10 flex items-center justify-between px-6 py-4 text-white">
        <a href="{{ route('catalog.index') }}" class="text-lg font-semibold">The Nice Park Rumpin</a>
        <div class="flex gap-4 text-sm">
            @auth
                <a href="{{ route('dashboard') }}">Pesanan Saya</a>
            @else
                <a href="{{ route('login') }}">Masuk</a>
                <a href="{{ route('register') }}">Daftar</a>
            @endauth
        </div>
    </nav>

    {{-- Hero dengan background image: ganti public/images/hero.jpg --}}
    <header class="relative flex min-h-[70vh] items-center justify-center bg-cover bg-center"
            style="background-image: url('{{ asset('images/hero.jpg') }}')">
        <div class="absolute inset-0 bg-black/45"></div>
        <div class="relative max-w-2xl px-6 text-center text-white">
            <h1 class="text-4xl font-bold sm:text-5xl">Liburan Seru di The Nice Park Rumpin</h1>
            <p class="mt-4 text-lg">Beli tiket masuk atau ajukan paket kunjungan sekolah, langsung dari website.</p>
            <a href="#tiket" class="mt-8 inline-block rounded-lg bg-emerald-500 px-6 py-3 font-semibold hover:bg-emerald-600">Lihat Tiket</a>
        </div>
    </header>

    {{-- Tiket umum --}}
    <section id="tiket" class="mx-auto max-w-6xl px-6 py-14">
        <h2 class="text-2xl font-bold">Tiket Umum</h2>
        <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($tickets as $product)
                @include('catalog._card', ['product' => $product])
            @endforeach
        </div>
    </section>

    {{-- Paket sekolah --}}
    <section id="sekolah" class="mx-auto max-w-6xl px-6 pb-14">
        <h2 class="text-2xl font-bold">Paket Kunjungan Sekolah</h2>
        <p class="mt-1 text-sm text-gray-600">Pengajuan ditinjau admin terlebih dahulu sebelum pembayaran.</p>
        <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($packages as $product)
                @include('catalog._card', ['product' => $product])
            @endforeach
        </div>
    </section>

    {{-- Galeri: gallery-1.jpg sampai gallery-4.jpg --}}
    <section class="mx-auto max-w-6xl px-6 pb-16">
        <h2 class="text-2xl font-bold">Galeri</h2>
        <div class="mt-6 grid grid-cols-2 gap-3 md:grid-cols-4">
            @foreach (range(1, 4) as $i)
                <img src="{{ asset("images/gallery-$i.jpg") }}" alt="Suasana The Nice Park Rumpin {{ $i }}"
                     class="h-40 w-full rounded-lg object-cover md:h-48">
            @endforeach
        </div>
    </section>

</body>
</html>
