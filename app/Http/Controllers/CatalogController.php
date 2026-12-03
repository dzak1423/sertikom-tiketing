<?php

namespace App\Http\Controllers;

use App\Models\Product;

class CatalogController extends Controller
{
    public function index()
    {
        return view('catalog.index', [
            'tickets' => Product::active()->ofType(Product::TYPE_TICKET)->get(),
            'packages' => Product::active()->ofType(Product::TYPE_SCHOOL_PACKAGE)->get(),
        ]);
    }

    public function show(Product $product)
    {
        abort_unless($product->is_active, 404);

        $product->load('images'); // satu query untuk galeri

        return view('catalog.show', compact('product'));
    }
}
