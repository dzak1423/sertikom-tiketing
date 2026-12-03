<x-admin-layout title="Tambah Tiket / Paket">
    <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data" class="card max-w-3xl p-6">
        @csrf
        @include('admin.products._form')
        <div class="mt-6 flex gap-3">
            <x-primary-button>Simpan</x-primary-button>
            <a href="{{ route('admin.products.index') }}" class="btn btn-soft">Batal</a>
        </div>
    </form>
</x-admin-layout>
