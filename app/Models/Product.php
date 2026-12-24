<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Product extends Model
{
    protected $fillable = ['name', 'description', 'price', 'image', 'subcategory_id'];

    public function subcategory(): BelongsTo
    {
        return $this->belongsTo(Subcategory::class);
    }

    /**
     * Accessor: getImageUrlAttribute
     * Call it in views as: $product->image_url
     * This fixes the conflict between Seeded images (assets) and Uploaded images (storage)
     */
    public function getImageUrlAttribute()
    {
        // 1. If image is null, return placeholder
        if (!$this->image) {
            return 'https://via.placeholder.com/300x300?text=No+Image';
        }

        // 2. If image is a full URL (external), return it
        if (Str::startsWith($this->image, ['http://', 'https://'])) {
            return $this->image;
        }

        // 3. If image exists in 'assets/img/products' (Seeder Data)
        // We use public_path to check existence on server
        if (file_exists(public_path('assets/img/products/' . $this->image))) {
            return asset('assets/img/products/' . $this->image);
        }

        // 4. Otherwise, assume it's in Storage (Uploaded Data)
        return asset('storage/' . $this->image);
    }
}
