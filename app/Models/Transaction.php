<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $table = 'transactions';
    protected $primaryKey = 'transaction_id';
    protected $fillable = [
        'transaction_code',
        'total_payment',
        'nominal_payment',
        'change',
        'payment_method',
    ];

    public function products()
    {
        return $this->belongsToMany(Product::class, 'products_transactions', 'transaction_id', 'product_id')
            ->withPivot('quantity', 'subtotal')
            ->withTimestamps();
    }
}
