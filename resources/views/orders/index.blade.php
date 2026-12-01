<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">Pesanan Saya</h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-5xl space-y-4 px-4 sm:px-6 lg:px-8">
            @forelse ($orders as $order)
                <a href="{{ route('orders.show', $order) }}" class="block rounded-lg bg-white p-6 shadow hover:shadow-md">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <p class="font-mono text-sm text-gray-500">{{ $order->order_code }}</p>
                            <p class="font-semibold text-gray-900">
                                {{ $order->items->map(fn ($i) => $i->product->name . ' x' . $i->quantity)->implode(', ') }}
                            </p>
                            <p class="text-sm text-gray-500">Kunjungan: {{ $order->visit_date->format('d M Y') }}</p>
                        </div>
                        <div class="text-right">
                            <p class="font-bold text-emerald-600">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
                            <x-status-badge :status="$order->status" />
                        </div>
                    </div>
                </a>
            @empty
                <div class="rounded-lg bg-white p-6 text-gray-500 shadow">
                    Belum ada pesanan. <a href="{{ route('catalog.index') }}" class="text-emerald-600">Lihat katalog</a>
                </div>
            @endforelse

            {{ $orders->links() }}
        </div>
    </div>
</x-app-layout>
