<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo; // للارتباط بالأب
use Illuminate\Database\Eloquent\Relations\HasMany;   // للارتباط بالأبناء

class Subcategory extends Model
{
    protected $fillable = ['name', 'category_id'];

    /**
     * القسم الفرعي ينتمي لقسم رئيسي واحد
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * القسم الفرعي يحتوي على منتجات كثيرة
     */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }
}
