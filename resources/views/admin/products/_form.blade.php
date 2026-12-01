@php $p = $product ?? null; @endphp

<div class="space-y-4">
    <div>
        <x-input-label for="name" value="Nama" />
        <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $p?->name)" required />
        <x-input-error :messages="$errors->get('name')" class="mt-1" />
    </div>

    <div>
        <x-input-label for="type" value="Jenis" />
        <select id="type" name="type" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
            <option value="ticket" @selected(old('type', $p?->type) === 'ticket')>Tiket umum</option>
            <option value="school_package" @selected(old('type', $p?->type) === 'school_package')>Paket sekolah</option>
        </select>
        <x-input-error :messages="$errors->get('type')" class="mt-1" />
    </div>

    <div>
        <x-input-label for="description" value="Deskripsi" />
        <textarea id="description" name="description" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">{{ old('description', $p?->description) }}</textarea>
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
        <textarea id="terms" name="terms" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">{{ old('terms', $p?->terms) }}</textarea>
        <x-input-error :messages="$errors->get('terms')" class="mt-1" />
    </div>

    <div>
        <x-input-label for="image" value="Gambar (maks 2 MB)" />
        <input id="image" name="image" type="file" accept="image/*" class="mt-1 block w-full text-sm">
        <x-input-error :messages="$errors->get('image')" class="mt-1" />
        @if ($p?->image)
            <img src="{{ $p->image_url }}" alt="" class="mt-2 h-24 rounded">
        @endif
    </div>

    <label class="flex items-center gap-2 text-sm">
        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $p?->is_active ?? true)) class="rounded border-gray-300">
        Tampilkan di katalog
    </label>
</div>
