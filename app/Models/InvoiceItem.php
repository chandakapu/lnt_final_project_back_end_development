<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['invoice_id', 'product_id', 'nama_barang', 'kategori_barang', 'harga_satuan', 'kuantitas', 'subtotal'])]
class InvoiceItem extends Model
{
    use HasFactory;

    /**
     * Get the invoice that owns the item.
     */
    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class, 'invoice_id');
    }

    /**
     * Get the product associated with the invoice item.
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    /**
     * Accessor to get the formatted unit price.
     */
    public function getHargaSatuanFormattedAttribute(): string
    {
        return 'Rp. ' . number_format($this->harga_satuan, 0, ',', '.');
    }

    /**
     * Accessor to get the formatted subtotal.
     */
    public function getSubtotalFormattedAttribute(): string
    {
        return 'Rp. ' . number_format($this->subtotal, 0, ',', '.');
    }
}
