<x-app-layout>
    <section class="mx-auto max-w-7xl px-4 pt-6 sm:px-6 lg:px-8">
        <div class="relative overflow-hidden rounded-3xl bg-gray-700 bg-cover bg-center shadow-2xl"
             style="background-image: url('{{ asset('images/hero.jpg') }}')">
            <div class="absolute inset-0 bg-emerald-950/55"></div>
            <div class="relative px-8 py-24 text-center text-white sm:py-32">
                <h1 class="mx-auto max-w-3xl text-4xl font-extrabold sm:text-5xl">Liburan Seru di The Nice Park Rumpin</h1>
                <p class="mx-auto mt-4 max-w-xl text-lg text-emerald-50">Beli tiket masuk atau ajukan paket kunjungan sekolah, langsung dari website.</p>
                <a href="#tiket" class="btn btn-soft mt-8">Lihat Tiket</a>
            </div>
        </div>
    </section>

    <section id="tiket" class="mx-auto max-w-7xl px-4 pt-14 sm:px-6 lg:px-8">
        <h2 class="text-2xl font-extrabold text-emerald-950">Tiket Umum</h2>
        <div class="mt-6 grid gap-8 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($tickets as $product)
                @include('catalog._card', ['product' => $product])
            @endforeach
        </div>
    </section>

    <section id="sekolah" class="mx-auto max-w-7xl px-4 pt-14 sm:px-6 lg:px-8">
        <h2 class="text-2xl font-extrabold text-emerald-950">Paket Kunjungan Sekolah</h2>
        <p class="mt-1 text-sm text-gray-600">Pengajuan ditinjau admin terlebih dahulu sebelum pembayaran.</p>
        <div class="mt-6 grid gap-8 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($packages as $product)
                @include('catalog._card', ['product' => $product])
            @endforeach
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 pt-14 sm:px-6 lg:px-8">
        <h2 class="text-2xl font-extrabold text-emerald-950">Galeri</h2>
        <div class="mt-6 grid grid-cols-2 gap-5 md:grid-cols-4">
            @foreach (range(1, 4) as $i)
                <img src="{{ asset("images/park$i.jpg") }}" alt="Suasana The Nice Park Rumpin {{ $i }}"
                     class="h-40 w-full rounded-2xl object-cover shadow-lg md:h-48">
            @endforeach
        </div>
    </section>
</x-app-layout>
