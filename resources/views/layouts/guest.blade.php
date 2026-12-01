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
        <div class="flex min-h-screen items-center justify-center px-4 py-10">
            <div class="grid w-full max-w-4xl overflow-hidden rounded-3xl bg-white shadow-2xl lg:grid-cols-2">
                <div class="relative hidden bg-gray-700 bg-cover bg-center lg:block"
                     style="background-image: url('{{ asset('images/hero.jpg') }}')">
                    <div class="absolute inset-0 bg-emerald-950/60"></div>
                    <div class="relative flex h-full flex-col justify-end p-10 text-white">
                        <x-application-logo class="h-12 w-12 text-lg" />
                        <h2 class="mt-6 text-3xl font-extrabold">The Nice Park Rumpin</h2>
                        <p class="mt-2 text-emerald-50">Beli tiket masuk dan ajukan paket kunjungan sekolah langsung dari website.</p>
                    </div>
                </div>

                <div class="p-8 sm:p-12">
                    <a href="{{ route('catalog.index') }}" class="mb-8 flex items-center gap-3 lg:hidden">
                        <x-application-logo class="h-10 w-10 text-sm" />
                        <span class="font-extrabold text-emerald-900">The Nice Park Rumpin</span>
                    </a>

                    {{ $slot }}
                </div>
            </div>
        </div>
    </body>
</html>
