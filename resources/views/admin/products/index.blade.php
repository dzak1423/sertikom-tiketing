<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Kelola Tiket dan Paket</h2>
            <a href="{{ route('admin.products.create') }}" class="rounded bg-emerald-600 px-4 py-2 text-sm text-white">Tambah</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="overflow-x-auto rounded-lg bg-white shadow">
                <table class="min-w-full text-left text-sm">
                    <thead class="border-b text-gray-500">
                        <tr><th class="px-6 py-3">Nama</th><th class="px-6 py-3">Jenis</th><th class="px-6 py-3">Harga</th><th class="px-6 py-3">Aktif</th><th class="px-6 py-3">Aksi</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($products as $product)
                            <tr class="border-b last:border-0">
                                <td class="px-6 py-3 font-medium">{{ $product->name }}</td>
                                <td class="px-6 py-3">{{ $product->type === 'ticket' ? 'Tiket umum' : 'Paket sekolah' }}</td>
                                <td class="px-6 py-3">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                                <td class="px-6 py-3">{{ $product->is_active ? 'Ya' : 'Tidak' }}</td>
                                <td class="flex gap-3 px-6 py-3">
                                    <a href="{{ route('admin.products.edit', $product) }}" class="text-yellow-600">Edit</a>
                                    <form method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('Hapus produk ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-red-600">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-6 py-4 text-gray-500">Belum ada produk.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-6">{{ $products->links() }}</div>
        </div>
    </div>
</x-app-layout>
