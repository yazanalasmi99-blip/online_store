<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    // تصحيح: الحقل في قاعدة البيانات هو icon وليس image
    // في المناقشة: هذا يحمي من Mass Assignment Vulnerability
    protected $fillable = ['name', 'icon'];

    /**
     * القسم الرئيسي يحتوي على أقسام فرعية كثيرة
     * العلاقة: One-to-Many
     */
    public function subcategories(): HasMany
    {
        return $this->hasMany(Subcategory::class);
    }
}
