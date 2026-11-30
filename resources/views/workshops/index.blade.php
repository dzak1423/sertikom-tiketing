<x-app-layout>
    <div class="py-12">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            @foreach ($workshops as $workshop)
                <article class="mb-4 rounded-lg bg-white p-6 shadow">
                    <h2 class="text-xl font-semibold">{{ $workshop->title }}</h2>
                    <p class="mt-2 text-gray-600">{{ $workshop->speaker }}</p>
                    <a class="mt-4 inline-block text-indigo-600" href="{{ route('workshops.show', $workshop) }}">Lihat detail</a>
                </article>
            @endforeach

            {{ $workshops->links() }}
        </div>
    </div>
</x-app-layout>
