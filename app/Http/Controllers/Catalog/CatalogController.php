<?php

namespace App\Http\Controllers\Catalog;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    /**
     * Display the product catalog for users.
     */
    public function index(Request $request): View
    {
        $categories = Category::orderBy('nama_kategori', 'asc')->get();

        $query = Product::with('category');

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('search')) {
            $query->where('nama_barang', 'like', '%' . $request->search . '%');
        }

        // Show all products, but order by stock availability first then latest
        $products = $query->orderByRaw('jumlah_barang = 0 asc')
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('catalog.index', compact('products', 'categories'));
    }
}
