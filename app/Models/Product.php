<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'user_id','name', 'category', 'unit', 'cost_price', 'selling_price', 'stock', 'min_stock'
    ];

    public function isLowStock(): bool
    {
        return $this->stock <= $this->min_stock;
    }

    public function getProfitMarginAttribute(): int
    {
        return $this->selling_price - $this->cost_price;
    }
}