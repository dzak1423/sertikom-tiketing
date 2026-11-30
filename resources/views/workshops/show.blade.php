<x-app-layout>
    <div class="py-12">
        <div class="mx-auto max-w-3xl rounded-lg bg-white p-6 shadow sm:px-6 lg:px-8">
            <h1 class="text-2xl font-semibold">{{ $workshop->title }}</h1>
            <p class="mt-4">{{ $workshop->description }}</p>
            <dl class="mt-6 space-y-2">
                <div><dt class="font-semibold">Pembicara</dt><dd>{{ $workshop->speaker }}</dd></div>
                <div><dt class="font-semibold">Lokasi</dt><dd>{{ $workshop->location }}</dd></div>
                <div><dt class="font-semibold">Kuota</dt><dd>{{ $workshop->registrations_count }} / {{ $workshop->quota }}</dd></div>
            </dl>

            @auth
                <form method="POST" action="{{ route('registrations.store', $workshop) }}" class="mt-6">
                    @csrf
                    <button type="submit" class="rounded bg-indigo-600 px-4 py-2 text-white">Daftar</button>
                </form>
            @endauth
        </div>
    </div>
</x-app-layout>
