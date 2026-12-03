<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>The Nice Park Rumpin</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="antialiased">
        <div class="flex min-h-screen flex-col">
            @include('layouts.navigation')

            @isset($header)
                <header>
                    <div class="mx-auto max-w-7xl px-4 pt-8 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <x-flash />

            <main class="flex-1">
                {{ $slot }}
            </main>

            <!-- FOOTER -->
<footer class="mt-10 py-12 text-white" style="background-color: #022c22;">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <!-- ... rest of the footer content ... -->
                    <div class="grid grid-cols-1 gap-8 md:grid-cols-3">
                        
                        <!-- Brand & Description -->
                        <div>
                            <div class="flex items-center gap-3">
                                <x-application-logo class="h-10 w-10" />
                                <span class="text-xl font-extrabold text-white">The Nice Park</span>
                            </div>
                            <p class="mt-4 text-sm text-emerald-200">
                                Tempat liburan seru dan edukatif untuk keluarga dan sekolah di Rumpin, Bogor. Nikmati suasana alam yang asri dan fasilitas yang lengkap.
                            </p>
                        </div>

                        <!-- Quick Links -->
                        <div>
                            <h3 class="text-sm font-bold tracking-wider text-white uppercase">Tautan Cepat</h3>
                            <ul class="mt-4 space-y-2 text-sm text-emerald-200">
                                <li><a href="/#tiket" class="hover:text-white transition">Tiket Umum</a></li>
                                <li><a href="/#sekolah" class="hover:text-white transition">Paket Sekolah</a></li>
                                <li><a href="/#lokasi" class="hover:text-white transition">Lokasi & Peta</a></li>
                            </ul>
                        </div>

                        <!-- Contact Info -->
                        <div>
                            <h3 class="text-sm font-bold tracking-wider text-white uppercase">Hubungi Kami</h3>
                            <ul class="mt-4 space-y-3 text-sm text-emerald-200">
                                <li class="flex items-start gap-2">
                                    <svg class="h-5 w-5 shrink-0 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    <span>Rumpin, Bogor, Jawa Barat</span>
                                </li>
                                <li class="flex items-start gap-2">
                                    <svg class="h-5 w-5 shrink-0 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    <span>Buka Setiap Hari: 08.00 - 17.00 WIB</span>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <!-- Copyright Divider -->
                    <div class="mt-12 border-t border-emerald-800 pt-8 text-center text-sm text-emerald-400">
                        &copy; {{ date('Y') }} The Nice Park Rumpin. All rights reserved.
                    </div>
                </div>
            </footer>
        </div>
    </body>
</html>
