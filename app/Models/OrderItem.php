<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id', 'product_id', 'product_name', 'quantity', 'price'
    ];

    /**
     * العلاقة: العنصر ينتمي لطلب واحد
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * العلاقة: العنصر يشير لمنتج واحد
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
