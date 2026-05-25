<?php

namespace App\Http\Controllers\Catalog;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreInvoiceRequest;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class InvoiceController extends Controller
{
    /**
     * Display a listing of the user's invoices.
     */
    public function index(): View
    {
        $invoices = Invoice::where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('invoices.index', compact('invoices'));
    }

    /**
     * Show the checkout / invoice creation page.
     */
    public function create(): View|RedirectResponse
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('katalog.index')->with('error', 'Keranjang belanja Anda kosong.');
        }

        $cartItems = [];
        $total = 0;

        $products = Product::with('category')->whereIn('id', array_keys($cart))->get();

        foreach ($products as $product) {
            $quantity = $cart[$product->id];

            // Double check stock availability
            if ($product->jumlah_barang <= 0) {
                return redirect()->route('cart.index')->with('error', 'Barang "' . $product->nama_barang . '" sudah habis. Silakan hapus atau tunggu restock.');
            }

            if ($quantity > $product->jumlah_barang) {
                return redirect()->route('cart.index')->with('error', 'Stok untuk "' . $product->nama_barang . '" tidak mencukupi. Stok saat ini: ' . $product->jumlah_barang);
            }

            $subtotal = $product->harga_barang * $quantity;
            $total += $subtotal;

            $cartItems[] = (object) [
                'product' => $product,
                'quantity' => $quantity,
                'subtotal' => $subtotal,
            ];
        }

        return view('invoices.create', compact('cartItems', 'total'));
    }

    /**
     * Store the invoice in the database and clear the cart.
     */
    public function store(StoreInvoiceRequest $request): RedirectResponse
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('katalog.index')->with('error', 'Keranjang belanja Anda kosong.');
        }

        return DB::transaction(function () use ($request, $cart) {
            $products = Product::with('category')->whereIn('id', array_keys($cart))->lockForUpdate()->get();
            $total = 0;
            $itemsToCreate = [];

            // 1. Validate all items and calculate total
            foreach ($products as $product) {
                $quantity = $cart[$product->id];

                if ($product->jumlah_barang <= 0) {
                    throw new \Exception('Barang sudah habis, silakan tunggu hingga barang di-restock ulang: ' . $product->nama_barang);
                }

                if ($quantity > $product->jumlah_barang) {
                    throw new \Exception('Stok tidak mencukupi untuk barang: ' . $product->nama_barang);
                }

                $subtotal = $product->harga_barang * $quantity;
                $total += $subtotal;

                $itemsToCreate[] = [
                    'product_id' => $product->id,
                    'nama_barang' => $product->nama_barang,
                    'kategori_barang' => $product->category->nama_kategori,
                    'harga_satuan' => $product->harga_barang,
                    'kuantitas' => $quantity,
                    'subtotal' => $subtotal,
                ];
            }

            // 2. Create the Invoice
            $invoice = Invoice::create([
                'user_id' => auth()->id(),
                'alamat_pengiriman' => $request->alamat_pengiriman,
                'kode_pos' => $request->kode_pos,
                'total_harga' => $total,
            ]);

            // 3. Create items and decrement stocks
            foreach ($itemsToCreate as $itemData) {
                $itemData['invoice_id'] = $invoice->id;
                InvoiceItem::create($itemData);

                // Decrement stock
                $product = Product::find($itemData['product_id']);
                $product->decrement('jumlah_barang', $itemData['kuantitas']);
            }

            // 4. Clear the cart
            session()->forget('cart');

            return redirect()
                ->route('invoices.show', $invoice)
                ->with('success', 'Faktur pembelian berhasil dibuat dan disimpan.');
        });
    }

    /**
     * Show a specific invoice.
     */
    public function show(Invoice $invoice): View|RedirectResponse
    {
        // Authorization: Check if user owns the invoice or is an admin
        if (!auth()->user()->isAdmin() && $invoice->user_id !== auth()->id()) {
            abort(403, 'Anda tidak diizinkan untuk melihat faktur ini.');
        }

        $invoice->load(['user', 'items']);

        return view('invoices.show', compact('invoice'));
    }
}
