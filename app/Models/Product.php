<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['category_id', 'nama_barang', 'harga_barang', 'jumlah_barang', 'foto_barang'])]
class Product extends Model
{
    use HasFactory;

    /**
     * Get the category that owns the product.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    /**
     * Accessor to get the formatted price starting with Rp.
     */
    public function getHargaFormattedAttribute(): string
    {
        return 'Rp. ' . number_format($this->harga_barang, 0, ',', '.');
    }

    /**
     * Get the product's photo URL, falling back to a free public image placeholder if none is uploaded.
     */
    public function getFotoUrlAttribute(): string
    {
        if ($this->foto_barang) {
            return asset('storage/' . $this->foto_barang);
        }

        $fallbackImages = [
            'Laptop Asus ROG Strix G15' => 'asus_rog.png',
            'Smartphone Samsung Galaxy S23 Ultra' => 'samsung_s23.png',
            'Keyboard Mechanical Keychron K2' => 'keychron_k2.png',
            'Wireless Headphones Sony WH-1000XM5' => 'sony_wh1000xm5.png',
            'Kaos Polos Cotton Combed 30s' => 'kaos_polos.png',
            'Jaket Hoodie Fleece Tebal' => 'jaket_hoodie.png',
            'Celana Denim Slim Fit Jeans' => 'celana_denim.png',
            'Kopi Arabika Gayo Premium 250g' => 'kopi_gayo.png',
            'Indomie Goreng Rasa Rendang (Kardus)' => 'indomie_rendang.png',
            'Cokelat Silverqueen Chunky Bar 100g' => 'silverqueen.png',
            'Sapu dan Pengki Set Modern' => 'sapu_pengki.png',
            'Wajan Anti Lengket Teflon 24cm' => 'wajan_teflon.png',
            'Botol Minum Olahraga Sport Tumbler 1L' => 'sport_tumbler.png',
            'Matras Yoga Anti Slip TPE' => 'yoga_mat.png',
            'Buku Catatan Notebook A5 Hardcover' => 'notebook_a5.png',
            'Pulpen Gel Hitam 0.5mm (Pak isi 12)' => 'pulpen_gel.png',
        ];

        $imageName = $fallbackImages[$this->nama_barang] ?? 'elektronik.png';
        return asset('images/' . $imageName);
    }

    /**
     * Scope to filter available products (stock > 0).
     */
    public function scopeAvailable($query)
    {
        return $query->where('jumlah_barang', '>', 0);
    }
}
