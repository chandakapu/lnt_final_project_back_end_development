<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Invoice;
use App\Models\Product;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the admin dashboard.
     */
    public function index(): View
    {
        $totalProducts = Product::count();
        $totalCategories = Category::count();
        $outOfStock = Product::where('jumlah_barang', 0)->count();
        $totalInvoices = Invoice::count();
        $totalRevenue = Invoice::sum('total_harga');

        $recentInvoices = Invoice::with('user')
            ->latest()
            ->take(5)
            ->get();

        $lowStockProducts = Product::with('category')
            ->where('jumlah_barang', '<=', 5)
            ->orderBy('jumlah_barang', 'asc')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalProducts',
            'totalCategories',
            'outOfStock',
            'totalInvoices',
            'totalRevenue',
            'recentInvoices',
            'lowStockProducts'
        ));
    }
}
