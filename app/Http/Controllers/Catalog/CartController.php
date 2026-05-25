<?php

namespace App\Http\Controllers\Catalog;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    /**
     * Display the shopping cart.
     */
    public function index(): View
    {
        $cart = session()->get('cart', []);
        $cartItems = [];
        $total = 0;

        if (!empty($cart)) {
            $products = Product::with('category')->whereIn('id', array_keys($cart))->get();

            foreach ($products as $product) {
                $quantity = $cart[$product->id];
                $subtotal = $product->harga_barang * $quantity;
                $total += $subtotal;

                $cartItems[] = (object) [
                    'product' => $product,
                    'quantity' => $quantity,
                    'subtotal' => $subtotal,
                ];
            }
        }

        return view('cart.index', compact('cartItems', 'total'));
    }

    /**
     * Add a product to the cart.
     */
    public function add(Request $request, Product $product): RedirectResponse
    {
        // 1. Check if product is out of stock
        if ($product->jumlah_barang <= 0) {
            return redirect()->back()->with('error', 'Barang sudah habis, silakan tunggu hingga barang di-restock ulang.');
        }

        $cart = session()->get('cart', []);
        $currentQty = isset($cart[$product->id]) ? $cart[$product->id] : 0;
        $newQty = $currentQty + 1;

        // 2. Check if new quantity exceeds available stock
        if ($newQty > $product->jumlah_barang) {
            return redirect()->back()->with('error', 'Stok tidak mencukupi untuk menambah kuantitas barang ini.');
        }

        $cart[$product->id] = $newQty;
        session()->put('cart', $cart);

        return redirect()->route('cart.index')->with('success', 'Barang berhasil ditambahkan ke keranjang.');
    }

    /**
     * Update the quantity of a product in the cart.
     */
    public function update(Request $request, Product $product): RedirectResponse
    {
        $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $quantity = (int) $request->quantity;

        // Check if quantity exceeds stock
        if ($quantity > $product->jumlah_barang) {
            return redirect()->back()->with('error', 'Stok tidak mencukupi. Stok saat ini: ' . $product->jumlah_barang);
        }

        $cart = session()->get('cart', []);
        
        if (isset($cart[$product->id])) {
            $cart[$product->id] = $quantity;
            session()->put('cart', $cart);
        }

        return redirect()->route('cart.index')->with('success', 'Kuantitas barang berhasil diperbarui.');
    }

    /**
     * Remove a product from the cart.
     */
    public function remove(Product $product): RedirectResponse
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$product->id])) {
            unset($cart[$product->id]);
            session()->put('cart', $cart);
        }

        return redirect()->route('cart.index')->with('success', 'Barang berhasil dihapus dari keranjang.');
    }
}
