<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ShopController extends Controller
{
    public function home(Request $request)
    {
        $categories = Category::orderBy('name')->get();
        $filtering = $request->filled('q') || $request->filled('kategori') || $request->has('semua');

        // Mode cari / filter kategori / lihat semua
        if ($filtering) {
            $query = Product::with('category');

            if ($q = trim((string) $request->q)) {
                $query->where(function ($s) use ($q) {
                    $s->where('name', 'like', "%{$q}%")
                      ->orWhere('brand', 'like', "%{$q}%");
                });
            }

            if ($request->filled('kategori')) {
                $query->where('category_id', $request->kategori);
            }

            return view('shop.home', [
                'categories' => $categories,
                'filtering'  => true,
                'products'   => $query->latest()->simplePaginate(12)->withQueryString(),
                'deals'      => collect(),
                'tabs'       => [],
            ]);
        }

        // Beranda
        $promo = Product::with('category')
            ->whereNotNull('old_price')
            ->whereColumn('old_price', '>', 'price')
            ->where('stock', '>', 0)
            ->latest();

        return view('shop.home', [
            'categories' => $categories,
            'filtering'  => false,
            'products'   => null,
            'deals'      => (clone $promo)->take(10)->get(),
            'tabs'       => [
                'new'   => ['label' => 'Baru masuk',   'items' => Product::with('category')->latest()->take(12)->get()],
                'promo' => ['label' => 'Sedang promo', 'items' => (clone $promo)->take(12)->get()],
            ],
        ]);
    }

    public function show(Product $product)
    {
        // Simpan alamat ini supaya setelah login pengunjung kembali ke produk yang dibuka
        if (! Auth::check()) {
            session(['url.intended' => url()->current()]);
        }

        $product->load('category');

        $related = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('stock', '>', 0)
            ->latest()
            ->take(4)
            ->get();

        return view('shop.show', [
            'product'    => $product,
            'related'    => $related,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }
}