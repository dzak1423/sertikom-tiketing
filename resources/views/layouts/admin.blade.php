@php
    $user = auth()->user();

    $icons = [
        'home'    => 'M2.25 12l8.954-8.955a1.126 1.126 0 011.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25',
        'ticket'  => 'M16.5 6v.75m0 3v.75m0 3v.75m0 3V18m-9-5.25h5.25M7.5 15h3M3.375 5.25c-.621 0-1.125.504-1.125 1.125v3.026a2.999 2.999 0 010 5.198v3.026c0 .621.504 1.125 1.125 1.125h17.25c.621 0 1.125-.504 1.125-1.125v-3.026a2.999 2.999 0 010-5.198V6.375c0-.621-.504-1.125-1.125-1.125H3.375z',
        'school'  => 'M4.26 10.147a60.436 60.436 0 00-.491 6.347A48.627 48.627 0 0112 20.904a48.627 48.627 0 018.232-4.41 60.46 60.46 0 00-.491-6.347m-15.482 0a50.57 50.57 0 00-2.658-.813A59.905 59.905 0 0112 3.493a59.902 59.902 0 0110.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.697 50.697 0 0112 13.489a50.702 50.702 0 017.74-3.342M6.75 15a.75.75 0 100-1.5.75.75 0 000 1.5zm0 0v-3.675A55.378 55.378 0 0112 8.443m-7.007 11.55A5.981 5.981 0 006.75 15.75v-1.5',
        'orders'  => 'M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25z',
    ];

    $menu = [
        ['Ringkasan',     'admin.dashboard',            'admin.dashboard',            'home',   null],
        ['Tiket & Paket', 'admin.products.index',       'admin.products.*',           'ticket', null],
        ['Pengajuan',     'admin.school-submissions.index', 'admin.school-submissions.*', 'school', $pendingCount],
        ['Pesanan',       'admin.orders.index',         'admin.orders.*',             'orders', null],
    ];
@endphp
<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $title ? $title . ' | ' : '' }}Admin The Nice Park</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="antialiased">
        <div x-data="{ sidebar: false }" class="min-h-screen">

            {{-- Bilah atas untuk layar kecil --}}
            <div class="sticky top-0 z-30 flex items-center justify-between bg-emerald-950 px-4 py-3 text-white lg:hidden">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 font-extrabold">
                    <x-application-logo class="h-8 w-8 text-xs" /> Admin
                </a>
                <button type="button" @click="sidebar = true" class="rounded-lg p-2 hover:bg-emerald-900" aria-label="Buka menu">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
            </div>

            {{-- Latar gelap saat sidebar terbuka di layar kecil --}}
            <div x-show="sidebar" x-cloak @click="sidebar = false" class="fixed inset-0 z-40 bg-black/50 lg:hidden"></div>

            {{-- Sidebar --}}
            <aside :class="sidebar ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
                   class="fixed inset-y-0 left-0 z-50 flex w-64 flex-col bg-emerald-950 text-emerald-100 transition-transform duration-200">
                <div class="flex items-center justify-between px-5 py-6">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                        <x-application-logo class="h-10 w-10 text-sm" />
                        <span class="leading-tight">
                            <span class="block font-extrabold text-white">The Nice Park</span>
                            <span class="block text-xs text-emerald-300">Panel admin</span>
                        </span>
                    </a>
                    <button type="button" @click="sidebar = false" class="rounded-lg p-1 hover:bg-emerald-900 lg:hidden" aria-label="Tutup menu">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <nav class="flex-1 space-y-1 overflow-y-auto px-3">
                    @foreach ($menu as [$label, $route, $pattern, $icon, $badge])
                        @php $active = request()->routeIs($pattern); @endphp
                        <a href="{{ route($route) }}"
                           @class([
                               'flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold transition',
                               'bg-emerald-600 text-white shadow-lg' => $active,
                               'text-emerald-200 hover:bg-emerald-900 hover:text-white' => ! $active,
                           ])>
                            <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $icons[$icon] }}"/></svg>
                            <span class="flex-1">{{ $label }}</span>
                            @if ($badge)
                                <span class="rounded-full bg-amber-400 px-2 py-0.5 text-xs font-extrabold text-amber-950">{{ $badge }}</span>
                            @endif
                        </a>
                    @endforeach
                </nav>

                <div class="space-y-1 border-t border-emerald-900 p-3 text-sm">
                    <a href="{{ route('catalog.index') }}" class="block rounded-xl px-4 py-2.5 font-medium text-emerald-200 hover:bg-emerald-900 hover:text-white">Lihat situs</a>
                    <a href="{{ route('profile.edit') }}" class="block rounded-xl px-4 py-2.5 font-medium text-emerald-200 hover:bg-emerald-900 hover:text-white">Profil</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="block w-full rounded-xl px-4 py-2.5 text-left font-medium text-emerald-200 hover:bg-emerald-900 hover:text-white">Keluar</button>
                    </form>
                    <p class="truncate px-4 pt-2 text-xs text-emerald-400">{{ $user->name }}</p>
                </div>
            </aside>

            {{-- Konten --}}
            <div class="lg:pl-64">
                <main class="mx-auto max-w-6xl px-4 py-8 sm:px-6 lg:px-10">
                    @if ($title || isset($actions))
                        <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
                            <h1 class="text-2xl font-extrabold text-emerald-950">{{ $title }}</h1>
                            @isset($actions) <div class="flex items-center gap-2">{{ $actions }}</div> @endisset
                        </div>
                    @endif

                    <x-flash />

                    <div class="space-y-6">
                        {{ $slot }}
                    </div>
                </main>
            </div>
        </div>
    </body>
</html>
