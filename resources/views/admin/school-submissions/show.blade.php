<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">Tinjau Pengajuan</h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-3xl space-y-6 px-4 sm:px-6 lg:px-8">
            <div class="rounded-lg bg-white p-6 shadow text-sm space-y-1">
                <div class="text-lg font-semibold">{{ $submission->school_name }}</div>
                <div>Penanggung jawab: {{ $submission->pic_name }} ({{ $submission->pic_phone }})</div>
                <div>Pemesan: {{ $submission->order->user->name }}</div>
                <div>Peserta: {{ $submission->participant_count }}</div>
                <div>Tanggal kunjungan: {{ $submission->order->visit_date->format('d M Y') }}</div>
                <div>Paket: {{ $submission->order->items->map(fn ($i) => $i->product->name)->implode(', ') }}</div>
                <div class="font-bold">Total: Rp {{ number_format($submission->order->total_amount, 0, ',', '.') }}</div>
                <div>Status: <x-status-badge :status="$submission->review_status" /></div>
                @if ($submission->review_note)<div>Catatan: {{ $submission->review_note }}</div>@endif
                @if ($submission->reviewer)<div>Ditinjau oleh: {{ $submission->reviewer->name }}</div>@endif
            </div>

            @if ($submission->review_status === 'pending')
                <div class="grid gap-4 sm:grid-cols-2">
                    <form method="POST" action="{{ route('admin.school-submissions.approve', $submission) }}" class="rounded-lg bg-white p-6 shadow space-y-3">
                        @csrf @method('PATCH')
                        <textarea name="review_note" rows="2" placeholder="Catatan (opsional)" class="block w-full rounded-md border-gray-300 text-sm"></textarea>
                        <button class="rounded bg-emerald-600 px-4 py-2 text-white">Setujui</button>
                    </form>

                    <form method="POST" action="{{ route('admin.school-submissions.reject', $submission) }}" class="rounded-lg bg-white p-6 shadow space-y-3">
                        @csrf @method('PATCH')
                        <textarea name="review_note" rows="2" placeholder="Alasan penolakan (wajib)" class="block w-full rounded-md border-gray-300 text-sm" required></textarea>
                        <x-input-error :messages="$errors->get('review_note')" />
                        <button class="rounded bg-red-600 px-4 py-2 text-white">Tolak</button>
                    </form>
                </div>
            @endif

            <a href="{{ route('admin.school-submissions.index') }}" class="text-sm text-indigo-600">&larr; Kembali</a>
        </div>
    </div>
</x-app-layout>
