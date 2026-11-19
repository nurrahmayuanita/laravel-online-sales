<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductCatalogController extends Controller
{
    // Halaman daftar produk + filter
    public function index(Request $request): View
    {
        $products = Product::query()
            ->with('category')   // ambil kategori sekaligus (hindari query berulang)
            ->active()           // hanya produk is_active = true
            // Cari berdasarkan nama atau SKU
            ->when($request->filled('q'), function ($query) use ($request) {
                $keyword = $request->string('q')->toString();
                $query->where(function ($sub) use ($keyword) {
                    $sub->where('name', 'like', "%{$keyword}%")
                        ->orWhere('sku', 'like', "%{$keyword}%");
                });
            })
            // Filter kategori
            ->when($request->filled('category'), fn ($q) => $q->where('category_id', $request->integer('category')))
            // Filter harga minimum dan maksimum
            ->when($request->filled('min_price'), fn ($q) => $q->where('price', '>=', $request->input('min_price')))
            ->when($request->filled('max_price'), fn ($q) => $q->where('price', '<=', $request->input('max_price')))
            // Hanya yang stoknya ada
            ->when($request->boolean('ready'), fn ($q) => $q->where('stock', '>', 0));

        // Pengurutan sesuai pilihan pengguna
        match ($request->input('sort')) {
            'price_asc'  => $products->orderBy('price'),
            'price_desc' => $products->orderByDesc('price'),
            'name'       => $products->orderBy('name'),
            default      => $products->latest(),
        };

        return view('shop.index', [
            'products'   => $products->paginate(12)->withQueryString(),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    // Halaman detail produk (dicari lewat slug)
    public function show(Product $product): View
    {
        abort_unless($product->is_active, 404); // produk nonaktif = tidak ada
        $product->load('category');

        return view('shop.show', compact('product'));
    }
}