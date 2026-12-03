<x-admin-layout :title="'Pesanan ' . $order->order_code">
    <x-slot name="actions">
        <a href="{{ route('admin.orders.index') }}" class="btn btn-soft">Kembali</a>
    </x-slot>

    <div class="max-w-3xl space-y-6">
        <div class="card space-y-1 p-6 text-sm">
            <div>Pelanggan: {{ $order->user->name }} ({{ $order->user->email }})</div>
            <div>Jenis: {{ $order->isSchool() ? 'Paket sekolah' : 'Tiket umum' }}</div>
            <div>Tanggal kunjungan: {{ $order->visit_date->format('d M Y') }}</div>
            <div>Status: <x-status-badge :status="$order->status" /></div>
            <ul class="mt-3 list-disc pl-5">
                @foreach ($order->items as $item)
                    <li>{{ $item->product->name }} x{{ $item->quantity }} = Rp {{ number_format($item->subtotal, 0, ',', '.') }}</li>
                @endforeach
            </ul>
            <div class="pt-2 text-lg font-bold">Total: Rp {{ number_format($order->total_amount, 0, ',', '.') }}</div>
        </div>

        @if ($order->schoolSubmission)
            <div class="card p-6 text-sm">
                <a class="font-semibold text-emerald-700 hover:underline" href="{{ route('admin.school-submissions.show', $order->schoolSubmission) }}">Lihat pengajuan sekolah</a>
            </div>
        @endif

        <div class="card p-6">
            <h2 class="font-bold text-emerald-950">Pembayaran</h2>
            <ul class="mt-3 space-y-2 text-sm">
                @forelse ($order->payments as $payment)
                    <li class="flex flex-wrap items-center justify-between gap-2">
                        <span class="font-mono">{{ $payment->midtrans_order_id }}</span>
                        <span>{{ $payment->method ?? '-' }}</span>
                        <span>{{ $payment->paid_at?->format('d M Y H:i') ?? '-' }}</span>
                        <x-status-badge :status="$payment->status" />
                    </li>
                @empty
                    <li class="text-gray-500">Belum ada pembayaran.</li>
                @endforelse
            </ul>
        </div>

        @if ($order->eTickets->isNotEmpty())
            <div class="card p-6 text-sm">
                E-ticket: @foreach ($order->eTickets as $t)<span class="font-mono">{{ $t->ticket_code }}</span> @endforeach
            </div>
        @endif
    </div>
</x-admin-layout>
