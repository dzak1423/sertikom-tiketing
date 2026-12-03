<x-app-layout>
    <!-- Hero Section -->
    <!-- Added mt-32 to push the hero down below the navbar, while keeping pt-6 for general spacing -->
    <section class="mx-auto max-2xl px-4 mt-32 pt-6 pb-12 sm:px-6 lg:px-8 relative z-10">
        <div class="relative overflow-hidden rounded-3xl bg-gray-700 bg-cover bg-center shadow-2xl"
             style="background-image: url('{{ asset('images/hero.jpg') }}')">
            <div class="absolute inset-0 bg-emerald-950/55"></div>
            
            <!-- Standard padding so the text doesn't stretch the box too much -->
            <div class="relative px-8 py-24 text-center text-white sm:py-32">
                <h1 class="mx-auto max-w-3xl text-4xl font-extrabold sm:text-5xl">Liburan Seru di The Nice Park Rumpin</h1>
                
                <p class="mx-auto mt-4 max-w-xl text-lg text-emerald-50">Beli tiket masuk atau ajukan paket kunjungan sekolah, langsung dari website.</p>
                
                <a href="#tiket" class="btn btn-soft mt-8">Lihat Tiket</a>
            </div>
        </div>
    </section>

    <!-- Quick Info Section -->
    <!-- Removed z-10 and relative to let it flow normally -->
    <section class="mx-auto max-w-7xl px-4 pt-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 gap-6 md:grid-cols-4">
            
            <!-- Card 1: Jadwal Buka -->
            <div class="flex flex-col items-center rounded-2xl bg-white px-6 py-10 text-center shadow-[0_4px_20px_-4px_rgba(0,0,0,0.05)] ring-1 ring-gray-100">
                <div class="flex h-16 w-16 items-center justify-center rounded-full bg-emerald-100">
                    <svg class="h-7 w-7 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
                <h3 class="mt-6 text-sm font-extrabold tracking-wide text-emerald-600 uppercase">Jadwal Buka</h3>
                <p class="mt-2 text-lg font-extrabold text-gray-900">Buka Sepanjang Minggu</p>
                <p class="mt-3 text-sm text-gray-500 leading-relaxed">
                    Senin - Jumat dari 09:00 - 17:45 <br class="hidden sm:block"> & Sabtu - Minggu dari <br class="hidden sm:block"> 08:00 - 17:45
                </p>
            </div>

            <!-- Card 2: Lokasi -->
            <div class="flex flex-col items-center rounded-2xl bg-white px-6 py-10 text-center shadow-[0_4px_20px_-4px_rgba(0,0,0,0.05)] ring-1 ring-gray-100">
                <div class="flex h-16 w-16 items-center justify-center rounded-full bg-emerald-100">
                    <svg class="h-7 w-7 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                </div>
                <h3 class="mt-6 text-sm font-extrabold tracking-wide text-emerald-600 uppercase">Lokasi</h3>
                <p class="mt-2 text-lg font-extrabold text-gray-900">Rumpin, Kab.Bogor</p>
                <p class="mt-3 text-sm text-gray-500 leading-relaxed">
                    Kp. Cisirung RT 003/RW 001, Desa Rabak, Kec. Rumpin, Bogor.
                </p>
            </div>

            <!-- Card 3: Pembayaran -->
            <div class="flex flex-col items-center rounded-2xl bg-white px-6 py-10 text-center shadow-[0_4px_20px_-4px_rgba(0,0,0,0.05)] ring-1 ring-gray-100">
                <div class="flex h-16 w-16 items-center justify-center rounded-full bg-emerald-100">
                    <svg class="h-7 w-7 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm14 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" />
                    </svg>
                </div>
                <h3 class="mt-6 text-sm font-extrabold tracking-wide text-emerald-600 uppercase">Langkah 3</h3>
                <p class="mt-2 text-lg font-extrabold text-gray-900">Bayar via QR</p>
                <p class="mt-3 text-sm text-gray-500 leading-relaxed">
                    Scan QR code dengan aplikasi pembayaranmu. Prosesnya cepat dan aman.
                </p>
            </div>

            <!-- Card 4: Tiket -->
            <div class="flex flex-col items-center rounded-2xl bg-white px-6 py-10 text-center shadow-[0_4px_20px_-4px_rgba(0,0,0,0.05)] ring-1 ring-gray-100">
                <div class="flex h-16 w-16 items-center justify-center rounded-full bg-emerald-100">
                    <svg class="h-7 w-7 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z" />
                    </svg>
                </div>
                <h3 class="mt-6 text-sm font-extrabold tracking-wide text-emerald-600 uppercase">Tiket</h3>
                <p class="mt-2 text-lg font-extrabold text-gray-900">Mulai dari Rp35.000</p>
                <p class="mt-3 text-sm text-gray-500 leading-relaxed">
                    Harga Tiket Terjangkau untuk Keluarga dan Sekolah.
                </p>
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

    <!-- MAP SECTION GOES HERE -->
    <section id="lokasi" class="mx-auto max-w-7xl px-4 pt-14 pb-16 sm:px-6 lg:px-8">
        <h2 class="text-2xl font-extrabold text-emerald-950">Lokasi Kami</h2>
        <p class="mt-1 text-sm text-gray-600">Temukan kami di The Nice Park Rumpin.</p>
        
        <div class="mt-6 w-full overflow-hidden rounded-3xl shadow-lg ring-1 ring-gray-200">
            <iframe 
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d4723.204915612999!2d106.64555899999999!3d-6.4715536!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69dd925190fe89%3A0x5e075c53c9343460!2sTHE%20NICE%20PARK%20RUMPIN!5e1!3m2!1sid!2sid!4v1796130556487!5m2!1sid!2sid" 
                style="border:0; width: 100%; height: 450px;" 
                allowfullscreen="" 
                loading="lazy" 
                referrerpolicy="strict-origin-when-cross-origin">
            </iframe>
        </div>
    </section>
</x-app-layout>