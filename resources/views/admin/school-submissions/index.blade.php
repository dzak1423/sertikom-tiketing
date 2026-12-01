<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">Pengajuan Sekolah</h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <form method="GET" class="mb-4 flex items-center gap-2 text-sm">
                <select name="status" class="rounded-md border-gray-300">
                    <option value="">Semua status</option>
                    @foreach (['pending' => 'Menunggu', 'approved' => 'Disetujui', 'rejected' => 'Ditolak'] as $v => $l)
                        <option value="{{ $v }}" @selected(request('status') === $v)>{{ $l }}</option>
                    @endforeach
                </select>
                <button class="rounded bg-gray-800 px-3 py-2 text-white">Filter</button>
            </form>

            <div class="overflow-x-auto rounded-lg bg-white shadow">
                <table class="min-w-full text-left text-sm">
                    <thead class="border-b text-gray-500">
                        <tr><th class="px-6 py-3">Sekolah</th><th class="px-6 py-3">Penanggung jawab</th><th class="px-6 py-3">Peserta</th><th class="px-6 py-3">Kunjungan</th><th class="px-6 py-3">Status</th><th class="px-6 py-3"></th></tr>
                    </thead>
                    <tbody>
                        @forelse ($submissions as $s)
                            <tr class="border-b last:border-0">
                                <td class="px-6 py-3 font-medium">{{ $s->school_name }}</td>
                                <td class="px-6 py-3">{{ $s->pic_name }}</td>
                                <td class="px-6 py-3">{{ $s->participant_count }}</td>
                                <td class="px-6 py-3">{{ $s->order->visit_date->format('d M Y') }}</td>
                                <td class="px-6 py-3"><x-status-badge :status="$s->review_status" /></td>
                                <td class="px-6 py-3"><a class="text-indigo-600" href="{{ route('admin.school-submissions.show', $s) }}">Tinjau</a></td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-6 py-4 text-gray-500">Belum ada pengajuan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-6">{{ $submissions->links() }}</div>
        </div>
    </div>
</x-app-layout>
