@php $p = $product ?? null; @endphp

<div class="space-y-4">
    <div>
        <x-input-label for="name" value="Nama" />
        <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $p?->name)" required />
        <x-input-error :messages="$errors->get('name')" class="mt-1" />
    </div>

    <div>
        <x-input-label for="type" value="Jenis" />
        <select id="type" name="type" class="mt-1 block w-full rounded-md shadow-sm">
            <option value="ticket" @selected(old('type', $p?->type) === 'ticket')>Tiket umum</option>
            <option value="school_package" @selected(old('type', $p?->type) === 'school_package')>Paket sekolah</option>
        </select>
        <x-input-error :messages="$errors->get('type')" class="mt-1" />
    </div>

    <div>
        <x-input-label for="description" value="Deskripsi" />
        <textarea id="description" name="description" rows="3" class="mt-1 block w-full rounded-md shadow-sm">{{ old('description', $p?->description) }}</textarea>
        <x-input-error :messages="$errors->get('description')" class="mt-1" />
    </div>

    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <x-input-label for="price" value="Harga (Rp)" />
            <x-text-input id="price" name="price" type="number" min="0" step="1" class="mt-1 block w-full" :value="old('price', $p ? (int) $p->price : null)" required />
            <x-input-error :messages="$errors->get('price')" class="mt-1" />
        </div>
        <div>
            <x-input-label for="min_participants" value="Minimal peserta (paket sekolah)" />
            <x-text-input id="min_participants" name="min_participants" type="number" min="1" class="mt-1 block w-full" :value="old('min_participants', $p?->min_participants)" />
            <x-input-error :messages="$errors->get('min_participants')" class="mt-1" />
        </div>
    </div>

    <div>
        <x-input-label for="terms" value="Ketentuan kunjungan" />
        <textarea id="terms" name="terms" rows="3" class="mt-1 block w-full rounded-md shadow-sm">{{ old('terms', $p?->terms) }}</textarea>
        <x-input-error :messages="$errors->get('terms')" class="mt-1" />
    </div>

    {{-- Gambar utama: tampil di kartu katalog dan di atas halaman detail --}}
    <div class="rounded-2xl bg-emerald-50 p-4" x-data="{ preview: null }">
        <x-input-label for="image" value="Gambar utama (maks 2 MB)" />
        <p class="text-xs text-gray-500">Gambar ini hanya milik produk ini dan tampil di katalog.</p>

        <div class="mt-3 flex flex-wrap items-center gap-4">
            @if ($p?->image)
                <img src="{{ $p->image_url }}" alt="Gambar utama saat ini" class="h-24 w-36 rounded-lg object-cover" x-show="! preview">
            @endif
            <img x-show="preview" x-cloak :src="preview" alt="Pratinjau gambar utama" class="h-24 w-36 rounded-lg object-cover">

            <input id="image" name="image" type="file" accept="image/*" class="block text-sm"
                   @change="preview = $event.target.files[0] ? URL.createObjectURL($event.target.files[0]) : null">
        </div>
        <x-input-error :messages="$errors->get('image')" class="mt-1" />

        @if ($p?->image)
            <label class="mt-3 flex items-center gap-2 text-sm text-red-700">
                <input type="checkbox" name="remove_image" value="1" class="rounded"> Hapus gambar utama
            </label>
        @endif
    </div>

    {{-- Galeri: beberapa gambar tambahan, tampil sebagai thumbnail di halaman detail --}}
    <div class="rounded-2xl bg-emerald-50 p-4" x-data="{ previews: [] }">
        <x-input-label for="gallery" value="Galeri tambahan (maks 8 gambar, masing-masing 2 MB)" />

        @if ($p && $p->images->isNotEmpty())
            <div class="mt-3 grid grid-cols-2 gap-3 sm:grid-cols-4">
                @foreach ($p->images as $img)
                    <label class="block cursor-pointer">
                        <img src="{{ $img->url }}" alt="Galeri {{ $loop->iteration }}" class="h-24 w-full rounded-lg object-cover">
                        <span class="mt-1 flex items-center gap-1 text-xs text-red-700">
                            <input type="checkbox" name="remove_gallery[]" value="{{ $img->id }}" class="rounded"> Hapus
                        </span>
                    </label>
                @endforeach
            </div>
        @endif

        <input id="gallery" name="gallery[]" type="file" accept="image/*" multiple class="mt-3 block text-sm"
               @change="previews = Array.from($event.target.files).map(f => URL.createObjectURL(f))">

        <div class="mt-3 grid grid-cols-2 gap-3 sm:grid-cols-4" x-show="previews.length" x-cloak>
            <template x-for="src in previews" :key="src">
                <img :src="src" alt="Pratinjau galeri" class="h-24 w-full rounded-lg object-cover">
            </template>
        </div>

        <x-input-error :messages="$errors->get('gallery')" class="mt-1" />
        <x-input-error :messages="$errors->get('gallery.*')" class="mt-1" />
    </div>

    <label class="flex items-center gap-2 text-sm">
        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $p?->is_active ?? true)) class="rounded">
        Tampilkan di katalog
    </label>
</div>
