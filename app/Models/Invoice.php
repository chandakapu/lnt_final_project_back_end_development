<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['user_id', 'nomor_invoice', 'alamat_pengiriman', 'kode_pos', 'total_harga'])]
class Invoice extends Model
{
    use HasFactory;

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($invoice) {
            if (empty($invoice->nomor_invoice)) {
                $today = date('Ymd');
                $latestInvoice = static::where('nomor_invoice', 'like', "INV-{$today}-%")
                    ->latest('id')
                    ->first();

                if ($latestInvoice) {
                    $parts = explode('-', $latestInvoice->nomor_invoice);
                    $seq = (int)end($parts);
                    $nextSeq = str_pad($seq + 1, 4, '0', STR_PAD_LEFT);
                } else {
                    $nextSeq = '0001';
                }

                $invoice->nomor_invoice = "INV-{$today}-{$nextSeq}";
            }
        });
    }

    /**
     * Get the user who owns the invoice.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Get the items for the invoice.
     */
    public function items(): HasMany
    {
        return $this->hasMany(InvoiceItem::class, 'invoice_id');
    }

    /**
     * Accessor to get the formatted total price.
     */
    public function getTotalHargaFormattedAttribute(): string
    {
        return 'Rp. ' . number_format($this->total_harga, 0, ',', '.');
    }
}
