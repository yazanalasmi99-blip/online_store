<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    // السماح بتعبئة هذه الحقول (Mass Assignment Protection)
    protected $fillable = [
        'user_id', 'name', 'email', 'phone', 'address', 'total_amount', 'status'
    ];

    /**
     * العلاقة: الطلب ينتمي لمستخدم واحد (Inverse One-to-Many)
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * العلاقة: الطلب يحتوي على عدة عناصر (One-to-Many)
     */
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}
