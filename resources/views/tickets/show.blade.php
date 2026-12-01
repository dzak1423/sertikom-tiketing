<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">E-Ticket</h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-xl space-y-6 px-4 sm:px-6 lg:px-8">
            @foreach ($order->eTickets as $ticket)
                <div class="overflow-hidden rounded-lg bg-white shadow">
                    <div class="bg-emerald-600 px-6 py-4 text-white">
                        <p class="text-xs uppercase tracking-wide">The Nice Park Rumpin</p>
                        <h3 class="text-xl font-semibold">E-Ticket</h3>
                    </div>

                    <div class="space-y-4 p-6">
                        <div>
                            <p class="text-xs uppercase text-gray-500">Kode tiket</p>
                            <p class="font-mono text-3xl font-bold tracking-widest">{{ $ticket->ticket_code }}</p>
                        </div>

                        <dl class="grid gap-4 sm:grid-cols-2 text-sm">
                            <div><dt class="text-xs uppercase text-gray-500">Pemesan</dt><dd>{{ $order->user->name }}</dd></div>
                            <div><dt class="text-xs uppercase text-gray-500">Kode pesanan</dt><dd class="font-mono">{{ $order->order_code }}</dd></div>
                            <div><dt class="text-xs uppercase text-gray-500">Tanggal kunjungan</dt><dd>{{ $order->visit_date->format('d M Y') }}</dd></div>
                            <div><dt class="text-xs uppercase text-gray-500">Status</dt><dd><x-status-badge :status="$ticket->status" /></dd></div>
                            <div class="sm:col-span-2">
                                <dt class="text-xs uppercase text-gray-500">Isi pesanan</dt>
                                <dd>{{ $order->items->map(fn ($i) => $i->product->name . ' x' . $i->quantity)->implode(', ') }}</dd>
                            </div>
                        </dl>

                        <button type="button" onclick="window.print()" class="rounded bg-gray-800 px-4 py-2 text-sm text-white">Cetak</button>
                    </div>
                </div>
            @endforeach

            <a href="{{ route('orders.show', $order) }}" class="text-sm text-emerald-700">&larr; Kembali ke pesanan</a>
        </div>
    </div>
</x-app-layout>
