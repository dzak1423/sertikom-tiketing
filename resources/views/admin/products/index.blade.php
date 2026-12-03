<x-admin-layout title="Tiket dan Paket">
    <x-slot name="actions">
        <a href="{{ route('admin.products.create') }}" class="btn btn-primary">Tambah tiket / paket</a>
    </x-slot>

    <div class="card overflow-x-auto">
        <table class="min-w-full text-left text-sm">
            <thead>
                <tr><th class="px-6">Produk</th><th class="px-6">Jenis</th><th class="px-6">Harga</th><th class="px-6">Aktif</th><th class="px-6">Aksi</th></tr>
            </thead>
            <tbody>
                @forelse ($products as $product)
                    <tr>
                        <td class="px-6 py-3">
                            <div class="flex items-center gap-3">
                                <x-product-image :product="$product" class="h-12 w-16 shrink-0 rounded-lg" />
                                <div>
                                    <p class="font-semibold text-emerald-950">{{ $product->name }}</p>
                                    <p class="text-xs text-gray-500">{{ $product->image ? 'Gambar utama' : 'Belum ada gambar' }}{{ $product->images_count ? ' + ' . $product->images_count . ' galeri' : '' }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-3">{{ $product->type === 'ticket' ? 'Tiket umum' : 'Paket sekolah' }}</td>
                        <td class="px-6 py-3">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                        <td class="px-6 py-3">{{ $product->is_active ? 'Ya' : 'Tidak' }}</td>
                        <td class="px-6 py-3">
                            <div class="flex gap-3">
                                <a href="{{ route('admin.products.edit', $product) }}" class="font-semibold text-amber-600 hover:underline">Edit</a>
                                <form method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('Hapus produk ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="font-semibold text-red-600 hover:underline">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-6 py-4 text-gray-500">Belum ada produk. Klik "Tambah tiket / paket" untuk membuat yang pertama.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div>{{ $products->links() }}</div>
</x-admin-layout>
