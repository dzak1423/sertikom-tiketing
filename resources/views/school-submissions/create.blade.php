<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">Ajukan Kunjungan Sekolah</h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-xl px-4 sm:px-6 lg:px-8">
            <div class="rounded-lg bg-white p-6 shadow">
                <h3 class="text-lg font-semibold">{{ $product->name }}</h3>
                <p class="text-emerald-600 font-bold">Rp {{ number_format($product->price, 0, ',', '.') }} / peserta</p>
                @if ($product->min_participants)
                    <p class="text-sm text-gray-500">Minimal {{ $product->min_participants }} peserta.</p>
                @endif

                <form method="POST" action="{{ route('school-submissions.store') }}" class="mt-6 space-y-4">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">

                    <div>
                        <x-input-label for="school_name" value="Nama sekolah" />
                        <x-text-input id="school_name" name="school_name" type="text" class="mt-1 block w-full" :value="old('school_name')" required />
                        <x-input-error :messages="$errors->get('school_name')" class="mt-1" />
                    </div>
                    <div>
                        <x-input-label for="pic_name" value="Nama penanggung jawab" />
                        <x-text-input id="pic_name" name="pic_name" type="text" class="mt-1 block w-full" :value="old('pic_name')" required />
                        <x-input-error :messages="$errors->get('pic_name')" class="mt-1" />
                    </div>
                    <div>
                        <x-input-label for="pic_phone" value="Nomor telepon" />
                        <x-text-input id="pic_phone" name="pic_phone" type="text" class="mt-1 block w-full" :value="old('pic_phone')" required />
                        <x-input-error :messages="$errors->get('pic_phone')" class="mt-1" />
                    </div>
                    <div>
                        <x-input-label for="participant_count" value="Jumlah peserta" />
                        <x-text-input id="participant_count" name="participant_count" type="number" min="1" class="mt-1 block w-full" :value="old('participant_count')" required />
                        <x-input-error :messages="$errors->get('participant_count')" class="mt-1" />
                    </div>
                    <div>
                        <x-input-label for="visit_date" value="Tanggal kunjungan" />
                        <x-text-input id="visit_date" name="visit_date" type="date" class="mt-1 block w-full"
                                      :value="old('visit_date')" min="{{ now()->format('Y-m-d') }}" required />
                        <x-input-error :messages="$errors->get('visit_date')" class="mt-1" />
                    </div>

                    <x-primary-button>Kirim Pengajuan</x-primary-button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
