<x-admin-layout title="Semua Pesanan">
    <form method="GET" class="flex items-center gap-2 text-sm">
        <select name="status" class="rounded-md">
            <option value="">Semua status</option>
            @foreach (['pending_review','pending_payment','paid','completed','rejected','expired','cancelled'] as $s)
                <option value="{{ $s }}" @selected(request('status') === $s)>{{ $s }}</option>
            @endforeach
        </select>
        <button class="btn btn-dark">Filter</button>
    </form>

    <div class="card overflow-x-auto">
        <table class="min-w-full text-left text-sm">
            <thead>
                <tr><th class="px-6">Kode</th><th class="px-6">Pelanggan</th><th class="px-6">Jenis</th><th class="px-6">Kunjungan</th><th class="px-6">Total</th><th class="px-6">Pesanan</th><th class="px-6">Pembayaran</th></tr>
            </thead>
            <tbody>
                @forelse ($orders as $order)
                    @php $last = $order->payments->last(); @endphp
                    <tr>
                        <td class="px-6 py-3 font-mono"><a class="text-emerald-700 hover:underline" href="{{ route('admin.orders.show', $order) }}">{{ $order->order_code }}</a></td>
                        <td class="px-6 py-3">{{ $order->user->name }}</td>
                        <td class="px-6 py-3">{{ $order->isSchool() ? 'Sekolah' : 'Umum' }}</td>
                        <td class="px-6 py-3">{{ $order->visit_date->format('d M Y') }}</td>
                        <td class="px-6 py-3">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                        <td class="px-6 py-3"><x-status-badge :status="$order->status" /></td>
                        <td class="px-6 py-3">@if ($last)<x-status-badge :status="$last->status" />@else - @endif</td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-6 py-4 text-gray-500">Tidak ada pesanan dengan filter ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div>{{ $orders->links() }}</div>
</x-admin-layout>
