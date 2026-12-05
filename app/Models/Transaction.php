<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Transaction extends Model
{
    protected $fillable = [
        'user_id','invoice_code', 'total_amount', 'total_cost', 'gross_profit', 'cash_received', 'change_amount'
    ];

    public function items(): HasMany
    {
        return $this->hasMany(TransactionItem::class);
    }
}