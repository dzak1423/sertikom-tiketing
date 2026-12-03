<x-admin-layout title="Ringkasan">
    {{-- Yang perlu ditindak ada di paling atas --}}
    <section class="card p-6">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <h2 class="text-lg font-extrabold text-emerald-950">Perlu ditindak</h2>
                <p class="mt-1 text-sm text-gray-600">
                    @if ($stats['pending_submissions'] > 0)
                        {{ $stats['pending_submissions'] }} pengajuan sekolah menunggu persetujuan Anda. Pelanggan baru bisa membayar setelah disetujui.
                    @else
                        Semua pengajuan sekolah sudah diproses.
                    @endif
                </p>
            </div>
            @if ($stats['pending_submissions'] > 0)
                <a href="{{ route('admin.school-submissions.index', ['status' => 'pending']) }}" class="btn btn-warn">Tinjau pengajuan</a>
            @endif
        </div>

        @if ($pending->isNotEmpty())
            <ul class="mt-5 divide-y divide-emerald-100">
                @foreach ($pending as $s)
                    <li class="flex flex-wrap items-center justify-between gap-2 py-3 text-sm">
                        <div>
                            <p class="font-semibold text-emerald-950">{{ $s->school_name }}</p>
                            <p class="text-gray-500">{{ $s->participant_count }} peserta, kunjungan {{ $s->order->visit_date->format('d M Y') }}</p>
                        </div>
                        <a href="{{ route('admin.school-submissions.show', $s) }}" class="font-semibold text-emerald-700 hover:underline">Tinjau</a>
                    </li>
                @endforeach
            </ul>
        @endif
    </section>

    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="card p-5">
            <p class="text-sm text-gray-500">Pendapatan terverifikasi</p>
            <p class="mt-1 text-2xl font-extrabold text-emerald-950">Rp {{ number_format($stats['revenue'], 0, ',', '.') }}</p>
        </div>
        <div class="card p-5">
            <p class="text-sm text-gray-500">Pesanan lunas</p>
            <p class="mt-1 text-2xl font-extrabold text-emerald-950">{{ $stats['paid'] }} <span class="text-sm font-medium text-gray-500">dari {{ $stats['orders'] }}</span></p>
        </div>
        <div class="card p-5">
            <p class="text-sm text-gray-500">Tiket dan paket</p>
            <p class="mt-1 text-2xl font-extrabold text-emerald-950">{{ $stats['products'] }}</p>
            <a href="{{ route('admin.products.create') }}" class="mt-2 inline-block text-sm font-semibold text-emerald-700 hover:underline">Tambah baru</a>
        </div>
        <div class="card p-5">
            <p class="text-sm text-gray-500">Pengajuan menunggu</p>
            <p class="mt-1 text-2xl font-extrabold {{ $stats['pending_submissions'] ? 'text-amber-600' : 'text-emerald-950' }}">{{ $stats['pending_submissions'] }}</p>
        </div>
    </section>

    <section class="card overflow-x-auto">
        <div class="flex items-center justify-between px-6 pt-6">
            <h2 class="text-lg font-extrabold text-emerald-950">Pesanan terbaru</h2>
            <a href="{{ route('admin.orders.index') }}" class="text-sm font-semibold text-emerald-700 hover:underline">Semua pesanan</a>
        </div>
        <table class="mt-3 min-w-full text-left text-sm">
            <thead>
                <tr><th class="px-6">Kode</th><th class="px-6">Pelanggan</th><th class="px-6">Total</th><th class="px-6">Status</th></tr>
            </thead>
            <tbody>
                @forelse ($latest as $order)
                    <tr>
                        <td class="px-6 py-3 font-mono"><a class="text-emerald-700 hover:underline" href="{{ route('admin.orders.show', $order) }}">{{ $order->order_code }}</a></td>
                        <td class="px-6 py-3">{{ $order->user->name }}</td>
                        <td class="px-6 py-3">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                        <td class="px-6 py-3"><x-status-badge :status="$order->status" /></td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-6 py-4 text-gray-500">Belum ada pesanan. Pesanan akan muncul di sini setelah pelanggan memesan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </section>
</x-admin-layout>
