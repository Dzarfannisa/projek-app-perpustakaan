<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'category_id', 'sku', 'name', 'brand', 'price', 'old_price', 'stock', 'image',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function transactionDetails()
    {
        return $this->hasMany(TransactionDetail::class);
    }

    public function getImageUrlAttribute(): ?string
    {
        return $this->image ? asset('storage/' . $this->image) : null;
    }

    public function getDiscountPercentAttribute(): int
    {
        if ($this->old_price && $this->old_price > $this->price) {
            return (int) round((1 - $this->price / $this->old_price) * 100);
        }

        return 0;
    }
}