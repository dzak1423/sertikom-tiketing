<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">Semua Pesanan</h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <form method="GET" class="mb-4 flex items-center gap-2 text-sm">
                <select name="status" class="rounded-md border-gray-300">
                    <option value="">Semua status</option>
                    @foreach (['pending_review','pending_payment','paid','completed','rejected','expired','cancelled'] as $s)
                        <option value="{{ $s }}" @selected(request('status') === $s)>{{ $s }}</option>
                    @endforeach
                </select>
                <button class="rounded bg-gray-800 px-3 py-2 text-white">Filter</button>
            </form>

            <div class="overflow-x-auto rounded-lg bg-white shadow">
                <table class="min-w-full text-left text-sm">
                    <thead class="border-b text-gray-500">
                        <tr><th class="px-6 py-3">Kode</th><th class="px-6 py-3">Pelanggan</th><th class="px-6 py-3">Jenis</th><th class="px-6 py-3">Kunjungan</th><th class="px-6 py-3">Total</th><th class="px-6 py-3">Pesanan</th><th class="px-6 py-3">Pembayaran</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($orders as $order)
                            @php $last = $order->payments->last(); @endphp
                            <tr class="border-b last:border-0">
                                <td class="px-6 py-3 font-mono"><a class="text-indigo-600" href="{{ route('admin.orders.show', $order) }}">{{ $order->order_code }}</a></td>
                                <td class="px-6 py-3">{{ $order->user->name }}</td>
                                <td class="px-6 py-3">{{ $order->isSchool() ? 'Sekolah' : 'Umum' }}</td>
                                <td class="px-6 py-3">{{ $order->visit_date->format('d M Y') }}</td>
                                <td class="px-6 py-3">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                                <td class="px-6 py-3"><x-status-badge :status="$order->status" /></td>
                                <td class="px-6 py-3">@if ($last)<x-status-badge :status="$last->status" />@else - @endif</td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="px-6 py-4 text-gray-500">Tidak ada pesanan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-6">{{ $orders->links() }}</div>
        </div>
    </div>
</x-app-layout>
