<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">Dashboard Admin</h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl space-y-8 px-4 sm:px-6 lg:px-8">
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
                <div class="rounded-lg bg-white p-6 shadow"><p class="text-sm text-gray-500">Produk</p><p class="text-3xl font-bold">{{ $stats['products'] }}</p></div>
                <div class="rounded-lg bg-white p-6 shadow"><p class="text-sm text-gray-500">Pesanan</p><p class="text-3xl font-bold">{{ $stats['orders'] }}</p></div>
                <div class="rounded-lg bg-white p-6 shadow"><p class="text-sm text-gray-500">Sudah dibayar</p><p class="text-3xl font-bold">{{ $stats['paid'] }}</p></div>
                <div class="rounded-lg bg-white p-6 shadow"><p class="text-sm text-gray-500">Pengajuan menunggu</p><p class="text-3xl font-bold">{{ $stats['pending_submissions'] }}</p></div>
                <div class="rounded-lg bg-white p-6 shadow"><p class="text-sm text-gray-500">Pendapatan</p><p class="text-2xl font-bold">Rp {{ number_format($stats['revenue'], 0, ',', '.') }}</p></div>
            </div>

            <div class="overflow-x-auto rounded-lg bg-white shadow">
                <h3 class="px-6 pt-6 font-semibold">Pesanan terbaru</h3>
                <table class="mt-4 min-w-full text-left text-sm">
                    <thead class="border-b text-gray-500">
                        <tr><th class="px-6 py-3">Kode</th><th class="px-6 py-3">Pelanggan</th><th class="px-6 py-3">Total</th><th class="px-6 py-3">Status</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($latest as $order)
                            <tr class="border-b last:border-0">
                                <td class="px-6 py-3 font-mono"><a class="text-indigo-600" href="{{ route('admin.orders.show', $order) }}">{{ $order->order_code }}</a></td>
                                <td class="px-6 py-3">{{ $order->user->name }}</td>
                                <td class="px-6 py-3">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                                <td class="px-6 py-3"><x-status-badge :status="$order->status" /></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-6 py-4 text-gray-500">Belum ada pesanan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
