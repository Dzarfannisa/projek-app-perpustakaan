<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session('cart', []);
        $products = Product::whereIn('id', array_keys($cart))->get()->keyBy('id');

        $items = [];
        $clean = [];
        $total = 0;

        foreach ($cart as $id => $qty) {
            $product = $products->get($id);

            // lewati produk yang sudah dihapus atau stoknya habis
            if (! $product || $product->stock < 1) {
                continue;
            }

            $qty = min((int) $qty, $product->stock);
            $subtotal = $product->price * $qty;
            $total += $subtotal;

            $clean[$id] = $qty;
            $items[] = [
                'product'  => $product,
                'quantity' => $qty,
                'subtotal' => $subtotal,
            ];
        }

        session(['cart' => $clean]);

        return view('shop.cart', [
            'items'      => $items,
            'total'      => $total,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function add(Request $request, Product $product)
    {
        $data = $request->validate(['quantity' => 'required|integer|min:1']);

        if ($product->stock < 1) {
            return back()->with('error', 'Maaf, stok produk ini habis.');
        }

        $cart = session('cart', []);
        $cart[$product->id] = min(($cart[$product->id] ?? 0) + $data['quantity'], $product->stock);
        session(['cart' => $cart]);

        return redirect()->route('cart.index')
            ->with('success', "{$product->name} masuk ke keranjang.");
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate(['quantity' => 'required|integer|min:0']);

        $cart = session('cart', []);

        if ($data['quantity'] === 0) {
            unset($cart[$product->id]);
        } else {
            $cart[$product->id] = min($data['quantity'], max($product->stock, 1));
        }

        session(['cart' => $cart]);

        return redirect()->route('cart.index');
    }

    public function remove(Product $product)
    {
        $cart = session('cart', []);
        unset($cart[$product->id]);
        session(['cart' => $cart]);

        return redirect()->route('cart.index')->with('success', 'Produk dihapus dari keranjang.');
    }
}