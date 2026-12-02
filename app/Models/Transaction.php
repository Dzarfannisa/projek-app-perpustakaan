<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Transaction extends Model
{
    protected $fillable = [
        'invoice_code',
        'source',
        'status',
        'user_id',
        'customer_id',
        'total_amount',
        'paid_amount',
        'change_amount',
        'transaction_date',
        'recipient_name',
        'recipient_phone',
        'shipping_address',
        'payment_proof',
    ];

    protected $casts = [
        'transaction_date' => 'datetime',
    ];

    public const STATUS_LABELS = [
        'pending'   => 'Menunggu pembayaran',
        'review'    => 'Menunggu verifikasi',
        'paid'      => 'Lunas',
        'cancelled' => 'Dibatalkan',
    ];

    public function details()
    {
        return $this->hasMany(TransactionDetail::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUS_LABELS[$this->status] ?? $this->status;
    }

    public function getProofUrlAttribute(): ?string
    {
        return $this->payment_proof ? asset('storage/' . $this->payment_proof) : null;
    }

    // Batalkan pesanan dan kembalikan stok. Mengembalikan true kalau berhasil dibatalkan.
    public function cancelAndRestock(): bool
    {
        return DB::transaction(function () {
            $locked = static::lockForUpdate()->find($this->id);

            if (! $locked || ! in_array($locked->status, ['pending', 'review'])) {
                return false;
            }

            foreach ($locked->details as $detail) {
                Product::whereKey($detail->product_id)->increment('stock', $detail->quantity);
            }

            $locked->update(['status' => 'cancelled']);

            return true;
        });
    }
}