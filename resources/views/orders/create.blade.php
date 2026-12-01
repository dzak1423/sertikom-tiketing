<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">Pesan Tiket</h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-xl px-4 sm:px-6 lg:px-8">
            <div class="rounded-lg bg-white p-6 shadow" x-data="{ qty: {{ (int) old('quantity', 1) }}, price: {{ (int) $product->price }} }">
                <h3 class="text-lg font-semibold">{{ $product->name }}</h3>
                <p class="text-emerald-600 font-bold">Rp {{ number_format($product->price, 0, ',', '.') }} / orang</p>

                <form method="POST" action="{{ route('orders.store') }}" class="mt-6 space-y-4">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">

                    <div>
                        <x-input-label for="visit_date" value="Tanggal kunjungan" />
                        <x-text-input id="visit_date" name="visit_date" type="date" class="mt-1 block w-full"
                                      :value="old('visit_date')" min="{{ now()->format('Y-m-d') }}" required />
                        <x-input-error :messages="$errors->get('visit_date')" class="mt-1" />
                    </div>

                    <div>
                        <x-input-label for="quantity" value="Jumlah tiket" />
                        <x-text-input id="quantity" name="quantity" type="number" min="1" max="50"
                                      class="mt-1 block w-full" x-model.number="qty" required />
                        <x-input-error :messages="$errors->get('quantity')" class="mt-1" />
                    </div>

                    <div class="rounded bg-gray-50 p-3 text-sm">
                        Perkiraan total:
                        <span class="font-semibold" x-text="'Rp ' + (qty * price).toLocaleString('id-ID')"></span>
                        <p class="text-xs text-gray-500">Total resmi dihitung ulang oleh server.</p>
                    </div>

                    <x-primary-button>Buat Pesanan</x-primary-button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
