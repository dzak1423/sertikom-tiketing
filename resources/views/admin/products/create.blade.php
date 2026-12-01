<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">Tambah Tiket / Paket</h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data" class="card p-6">
                @csrf
                @include('admin.products._form')
                <div class="mt-6 flex gap-3">
                    <x-primary-button>Simpan</x-primary-button>
                    <a href="{{ route('admin.products.index') }}" class="btn btn-soft">Batal</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
