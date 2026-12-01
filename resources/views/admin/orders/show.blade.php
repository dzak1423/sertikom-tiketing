<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">Pesanan {{ $order->order_code }}</h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-3xl space-y-6 px-4 sm:px-6 lg:px-8">
            <div class="rounded-lg bg-white p-6 shadow text-sm space-y-1">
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
                <div class="rounded-lg bg-white p-6 shadow text-sm">
                    <a class="text-indigo-600" href="{{ route('admin.school-submissions.show', $order->schoolSubmission) }}">Lihat pengajuan sekolah &rarr;</a>
                </div>
            @endif

            <div class="rounded-lg bg-white p-6 shadow">
                <h3 class="font-semibold">Pembayaran</h3>
                <ul class="mt-3 space-y-2 text-sm">
                    @forelse ($order->payments as $payment)
                        <li class="flex items-center justify-between">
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
                <div class="rounded-lg bg-white p-6 shadow text-sm">
                    E-ticket: @foreach ($order->eTickets as $t)<span class="font-mono">{{ $t->ticket_code }}</span> @endforeach
                </div>
            @endif

            <a href="{{ route('admin.orders.index') }}" class="text-sm text-indigo-600">&larr; Kembali</a>
        </div>
    </div>
</x-app-layout>
