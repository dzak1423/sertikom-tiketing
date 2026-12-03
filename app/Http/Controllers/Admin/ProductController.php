<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProductController extends Controller
{
    private const MAX_GALLERY = 8;

    public function index(): View
    {
        $products = Product::withCount('images')->latest()->paginate(10);

        return view('admin.products.index', compact('products'));
    }

    public function create(): View
    {
        return view('admin.products.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product = Product::create($data);
        $this->addGallery($request, $product);

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil dibuat.');
    }

    public function edit(Product $product): View
    {
        $product->load('images');

        return view('admin.products.edit', compact('product'));
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $data = $this->validated($request);

        // Total galeri (yang tersisa + yang baru) dibatasi
        $removeIds = collect($request->input('remove_gallery', []))->map(fn ($id) => (int) $id);
        $remaining = $product->images()->whereNotIn('id', $removeIds)->count();
        $incoming = count($request->file('gallery', []));

        if ($remaining + $incoming > self::MAX_GALLERY) {
            return back()->withInput()->withErrors([
                'gallery' => 'Galeri maksimal ' . self::MAX_GALLERY . ' gambar per produk.',
            ]);
        }

        // Gambar utama: ganti atau hapus
        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $data['image'] = $request->file('image')->store('products', 'public');
        } elseif ($request->boolean('remove_image') && $product->image) {
            Storage::disk('public')->delete($product->image);
            $data['image'] = null;
        }

        // Hapus gambar galeri yang dicentang (hanya milik produk ini)
        $product->images()->whereIn('id', $removeIds)->get()->each(function (ProductImage $img) {
            Storage::disk('public')->delete($img->path);
            $img->delete();
        });

        $product->update($data);
        $this->addGallery($request, $product);

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        // Produk yang sudah punya pesanan tidak dihapus, hanya dinonaktifkan
        if ($product->orderItems()->exists()) {
            $product->update(['is_active' => false]);

            return redirect()->route('admin.products.index')
                ->with('info', 'Produk sudah punya pesanan, jadi dinonaktifkan (tidak dihapus).');
        }

        $product->images->each(fn (ProductImage $img) => Storage::disk('public')->delete($img->path));

        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete(); // baris product_images ikut terhapus (cascade)

        return redirect()->route('admin.products.index')->with('success', 'Produk dihapus.');
    }

    private function addGallery(Request $request, Product $product): void
    {
        $next = (int) $product->images()->max('sort_order') + 1;

        foreach ($request->file('gallery', []) as $file) {
            $product->images()->create([
                'path' => $file->store('products/gallery', 'public'),
                'sort_order' => $next++,
            ]);
        }
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'type' => ['required', 'in:' . Product::TYPE_TICKET . ',' . Product::TYPE_SCHOOL_PACKAGE],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'min_participants' => ['nullable', 'integer', 'min:1', 'required_if:type,' . Product::TYPE_SCHOOL_PACKAGE],
            'terms' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'max:2048'],
            'gallery' => ['nullable', 'array', 'max:' . self::MAX_GALLERY],
            'gallery.*' => ['image', 'max:2048'],
            'remove_gallery' => ['nullable', 'array'],
            'remove_gallery.*' => ['integer'],
        ], [
            'name.required' => 'Nama wajib diisi.',
            'price.required' => 'Harga wajib diisi.',
            'min_participants.required_if' => 'Minimal peserta wajib diisi untuk paket sekolah.',
            'image.image' => 'Gambar utama harus berupa file gambar.',
            'image.max' => 'Ukuran gambar utama maksimal 2 MB.',
            'gallery.max' => 'Galeri maksimal ' . self::MAX_GALLERY . ' gambar.',
            'gallery.*.image' => 'Semua file galeri harus berupa gambar.',
            'gallery.*.max' => 'Setiap gambar galeri maksimal 2 MB.',
        ]);

        unset($data['image'], $data['gallery'], $data['remove_gallery']);
        $data['is_active'] = $request->boolean('is_active');

        if ($data['type'] === Product::TYPE_TICKET) {
            $data['min_participants'] = null;
        }

        return $data;
    }
}
