<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $table = 'products';
    protected $primaryKey = 'product_id';
    protected $fillable = [
        'product_code',
        'product_name',
        'product_category',
        'stock',
        'price',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class, 'product_category', 'category_id');
    }

    public function transactions()
    {
        return $this->belongsToMany(Transaction::class, 'products_transactions', 'product_id', 'transaction_id')
            ->withPivot('quantity', 'subtotal')
            ->withTimestamps();
    }
}
