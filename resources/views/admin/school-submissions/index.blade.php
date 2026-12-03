<x-admin-layout title="Pengajuan Sekolah">
    <form method="GET" class="flex items-center gap-2 text-sm">
        <select name="status" class="rounded-md">
            <option value="">Semua statusㅤ</option>
            @foreach (['pending' => 'Menunggu', 'approved' => 'Disetujui', 'rejected' => 'Ditolak'] as $v => $l)
                <option value="{{ $v }}" @selected(request('status') === $v)>{{ $l }}</option>
            @endforeach
        </select>
        <button class="btn btn-dark">Filter</button>
    </form>

    <div class="card overflow-x-auto">
        <table class="min-w-full text-left text-sm">
            <thead>
                <tr><th class="px-6">Sekolah</th><th class="px-6">Penanggung jawab</th><th class="px-6">Peserta</th><th class="px-6">Kunjungan</th><th class="px-6">Status</th><th class="px-6"></th></tr>
            </thead>
            <tbody>
                @forelse ($submissions as $s)
                    <tr>
                        <td class="px-6 py-3 font-medium">{{ $s->school_name }}</td>
                        <td class="px-6 py-3">{{ $s->pic_name }}</td>
                        <td class="px-6 py-3">{{ $s->participant_count }}</td>
                        <td class="px-6 py-3">{{ $s->order->visit_date->format('d M Y') }}</td>
                        <td class="px-6 py-3"><x-status-badge :status="$s->review_status" /></td>
                        <td class="px-6 py-3"><a class="font-semibold text-emerald-700 hover:underline" href="{{ route('admin.school-submissions.show', $s) }}">Tinjau</a></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-6 py-4 text-gray-500">Tidak ada pengajuan dengan filter ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <div>{{ $submissions->links() }}</div>
</x-admin-layout>
