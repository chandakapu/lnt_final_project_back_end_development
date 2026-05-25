<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = Category::all();
        
        $elektronik = $categories->where('nama_kategori', 'Elektronik')->first();
        $pakaian = $categories->where('nama_kategori', 'Pakaian')->first();
        $makanan = $categories->where('nama_kategori', 'Makanan & Minuman')->first();
        $peralatan = $categories->where('nama_kategori', 'Peralatan Rumah')->first();
        $olahraga = $categories->where('nama_kategori', 'Olahraga & Outdoor')->first();
        $buku = $categories->where('nama_kategori', 'Buku & Alat Tulis')->first();

        $products = [
            // Elektronik
            [
                'category_id' => $elektronik->id,
                'nama_barang' => 'Laptop Asus ROG Strix G15',
                'harga_barang' => 18500000,
                'jumlah_barang' => 8,
                'foto_barang' => null,
            ],
            [
                'category_id' => $elektronik->id,
                'nama_barang' => 'Smartphone Samsung Galaxy S23 Ultra',
                'harga_barang' => 19999000,
                'jumlah_barang' => 4,
                'foto_barang' => null,
            ],
            [
                'category_id' => $elektronik->id,
                'nama_barang' => 'Keyboard Mechanical Keychron K2',
                'harga_barang' => 1250000,
                'jumlah_barang' => 15,
                'foto_barang' => null,
            ],
            [
                'category_id' => $elektronik->id,
                'nama_barang' => 'Wireless Headphones Sony WH-1000XM5',
                'harga_barang' => 5200000,
                'jumlah_barang' => 0, // Out of stock to test validation!
                'foto_barang' => null,
            ],

            // Pakaian
            [
                'category_id' => $pakaian->id,
                'nama_barang' => 'Kaos Polos Cotton Combed 30s',
                'harga_barang' => 65000,
                'jumlah_barang' => 50,
                'foto_barang' => null,
            ],
            [
                'category_id' => $pakaian->id,
                'nama_barang' => 'Jaket Hoodie Fleece Tebal',
                'harga_barang' => 185000,
                'jumlah_barang' => 20,
                'foto_barang' => null,
            ],
            [
                'category_id' => $pakaian->id,
                'nama_barang' => 'Celana Denim Slim Fit Jeans',
                'harga_barang' => 299000,
                'jumlah_barang' => 3, // Low stock
                'foto_barang' => null,
            ],

            // Makanan
            [
                'category_id' => $makanan->id,
                'nama_barang' => 'Kopi Arabika Gayo Premium 250g',
                'harga_barang' => 85000,
                'jumlah_barang' => 30,
                'foto_barang' => null,
            ],
            [
                'category_id' => $makanan->id,
                'nama_barang' => 'Indomie Goreng Rasa Rendang (Kardus)',
                'harga_barang' => 115000,
                'jumlah_barang' => 12,
                'foto_barang' => null,
            ],
            [
                'category_id' => $makanan->id,
                'nama_barang' => 'Cokelat Silverqueen Chunky Bar 100g',
                'harga_barang' => 24000,
                'jumlah_barang' => 0, // Out of stock
                'foto_barang' => null,
            ],

            // Peralatan Rumah
            [
                'category_id' => $peralatan->id,
                'nama_barang' => 'Sapu dan Pengki Set Modern',
                'harga_barang' => 45000,
                'jumlah_barang' => 25,
                'foto_barang' => null,
            ],
            [
                'category_id' => $peralatan->id,
                'nama_barang' => 'Wajan Anti Lengket Teflon 24cm',
                'harga_barang' => 120000,
                'jumlah_barang' => 7,
                'foto_barang' => null,
            ],

            // Olahraga
            [
                'category_id' => $olahraga->id,
                'nama_barang' => 'Botol Minum Olahraga Sport Tumbler 1L',
                'harga_barang' => 75000,
                'jumlah_barang' => 40,
                'foto_barang' => null,
            ],
            [
                'category_id' => $olahraga->id,
                'nama_barang' => 'Matras Yoga Anti Slip TPE',
                'harga_barang' => 155000,
                'jumlah_barang' => 2, // Low stock
                'foto_barang' => null,
            ],

            // Buku & Alat Tulis
            [
                'category_id' => $buku->id,
                'nama_barang' => 'Buku Catatan Notebook A5 Hardcover',
                'harga_barang' => 38000,
                'jumlah_barang' => 18,
                'foto_barang' => null,
            ],
            [
                'category_id' => $buku->id,
                'nama_barang' => 'Pulpen Gel Hitam 0.5mm (Pak isi 12)',
                'harga_barang' => 30000,
                'jumlah_barang' => 10,
                'foto_barang' => null,
            ]
        ];

        foreach ($products as $productData) {
            Product::create($productData);
        }
    }
}
