<x-admin-layout title="Edit Tiket / Paket">
    <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data" class="card max-w-3xl p-6">
        @csrf @method('PUT')
        @include('admin.products._form')
        <div class="mt-6 flex gap-3">
            <x-primary-button>Perbarui</x-primary-button>
            <a href="{{ route('admin.products.index') }}" class="btn btn-soft">Batal</a>
        </div>
    </form>
</x-admin-layout>
