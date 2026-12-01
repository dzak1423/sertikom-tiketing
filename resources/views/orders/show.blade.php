<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">Detail Pesanan {{ $order->order_code }}</h2>
    </x-slot>

    @php
        $hasPending = $order->payments->contains('status', 'pending');
        $expired = $order->status === 'pending_payment' && ! $order->isPayable();
    @endphp

    <div class="py-8">
        <div class="mx-auto max-w-3xl space-y-6 px-4 sm:px-6 lg:px-8">
            <div class="rounded-lg bg-white p-6 shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500">Jenis: {{ $order->isSchool() ? 'Paket sekolah' : 'Tiket umum' }}</p>
                        <p class="text-sm text-gray-500">Tanggal kunjungan: {{ $order->visit_date->format('d M Y') }}</p>
                    </div>
                    <x-status-badge :status="$expired ? 'expired' : $order->status" />
                </div>

                <table class="mt-4 w-full text-sm">
                    <thead class="border-b text-left text-gray-500">
                        <tr><th class="py-2">Item</th><th>Harga</th><th>Jumlah</th><th class="text-right">Subtotal</th></tr>
                    </thead>
                    <tbody>
                        @foreach ($order->items as $item)
                            <tr class="border-b">
                                <td class="py-2">{{ $item->product->name }}</td>
                                <td>Rp {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                                <td>{{ $item->quantity }}</td>
                                <td class="text-right">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr><td colspan="3" class="pt-3 font-semibold">Total</td>
                            <td class="pt-3 text-right text-lg font-bold text-emerald-600">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td></tr>
                    </tfoot>
                </table>
            </div>

            @if ($order->schoolSubmission)
                <div class="rounded-lg bg-white p-6 shadow">
                    <h3 class="font-semibold">Pengajuan Sekolah</h3>
                    <dl class="mt-3 space-y-1 text-sm">
                        <div>Sekolah: {{ $order->schoolSubmission->school_name }}</div>
                        <div>Penanggung jawab: {{ $order->schoolSubmission->pic_name }} ({{ $order->schoolSubmission->pic_phone }})</div>
                        <div>Peserta: {{ $order->schoolSubmission->participant_count }}</div>
                        <div>Status: <x-status-badge :status="$order->schoolSubmission->review_status" /></div>
                        @if ($order->schoolSubmission->review_note)
                            <div>Catatan admin: {{ $order->schoolSubmission->review_note }}</div>
                        @endif
                    </dl>
                </div>
            @endif

            <div class="flex flex-wrap gap-3">
                @can('pay', $order)
                    <form method="POST" action="{{ route('payments.store', $order) }}">
                        @csrf
                        <button type="submit" class="rounded bg-emerald-600 px-5 py-2 font-semibold text-white hover:bg-emerald-700">Bayar Sekarang</button>
                    </form>
                @endcan

                @if ($hasPending)
                    <a href="{{ route('payments.check', $order) }}" class="rounded border border-gray-300 px-5 py-2 text-gray-700 hover:bg-gray-50">Cek Status Pembayaran</a>
                @endif

                @if ($order->eTickets->isNotEmpty())
                    <a href="{{ route('tickets.show', $order) }}" class="rounded bg-indigo-600 px-5 py-2 font-semibold text-white">Buka E-Ticket</a>
                @endif
            </div>

            @if ($order->payments->isNotEmpty())
                <div class="rounded-lg bg-white p-6 shadow">
                    <h3 class="font-semibold">Riwayat Pembayaran</h3>
                    <ul class="mt-3 space-y-2 text-sm">
                        @foreach ($order->payments as $payment)
                            <li class="flex items-center justify-between">
                                <span class="font-mono">{{ $payment->midtrans_order_id }}</span>
                                <span>{{ $payment->method ?? '-' }}</span>
                                <x-status-badge :status="$payment->status" />
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
