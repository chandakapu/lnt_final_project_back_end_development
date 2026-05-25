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
     * Scope to filter available products (stock > 0).
     */
    public function scopeAvailable($query)
    {
        return $query->where('jumlah_barang', '>', 0);
    }
}
