<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            'Elektronik',
            'Pakaian',
            'Makanan & Minuman',
            'Peralatan Rumah',
            'Olahraga & Outdoor',
            'Buku & Alat Tulis'
        ];

        foreach ($categories as $categoryName) {
            Category::create([
                'nama_kategori' => $categoryName
            ]);
        }
    }
}
