<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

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
}