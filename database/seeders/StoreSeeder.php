<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Subcategory;
use App\Models\Product;

class StoreSeeder extends Seeder
{
    public function run(): void
    {
        // --- 1. قسم الإلكترونيات ---
        $electronics = Category::create(['name' => 'إلكترونيات', 'icon' => 'fa-laptop-code']);

        // هواتف ذكية
        $phones = Subcategory::create(['name' => 'هواتف ذكية', 'category_id' => $electronics->id]);
        Product::create([
            'name' => 'آيفون 14 برو',
            'price' => 999.99,
            'image' => 'iphone14.jpg',
            'subcategory_id' => $phones->id,
            'description' => 'أحدث هاتف من آبل بأداء قوي وكاميرا احترافية.' // تمت إضافة الوصف
        ]);
        Product::create([
            'name' => 'سامسونج S23',
            'price' => 899.99,
            'image' => 'samsungs23.jpg',
            'subcategory_id' => $phones->id,
            'description' => 'هاتف سامسونج الرائد بتصميم أنيق وشاشة مبهرة.' // تمت إضافة الوصف
        ]);

        // حواسيب محمولة
        $laptops = Subcategory::create(['name' => 'حواسيب محمولة', 'category_id' => $electronics->id]);
        Product::create([
            'name' => 'ماك بوك برو',
            'price' => 1299.99,
            'image' => 'macbook.jpg',
            'subcategory_id' => $laptops->id,
            'description' => 'لابتوب للمحترفين بمعالج M2 الخارق.' // تمت إضافة الوصف
        ]);
        Product::create([
            'name' => 'ديل XPS',
            'price' => 1199.99,
            'image' => 'dellxps.jpg',
            'subcategory_id' => $laptops->id,
            'description' => 'أفضل لابتوب ويندوز بتصميم نحيف وأداء عالي.' // تمت إضافة الوصف
        ]);


        // --- 2. قسم الملابس ---
        $clothes = Category::create(['name' => 'ملابس', 'icon' => 'fa-tshirt']);

        // رجالي
        $men = Subcategory::create(['name' => 'رجالي', 'category_id' => $clothes->id]);
        Product::create([
            'name' => 'تيشيرت كلاسيكي',
            'price' => 25.00,
            'image' => 'tshirt.jpg',
            'subcategory_id' => $men->id,
            'description' => 'تيشيرت قطني مريح مناسب لكل الأوقات.' // تمت إضافة الوصف
        ]);
        Product::create([
            'name' => 'بنطال جينز أزرق',
            'price' => 45.50,
            'image' => 'jeans.jpg',
            'subcategory_id' => $men->id,
            'description' => 'بنطال جينز بقصة عصرية وجودة عالية.' // تمت إضافة الوصف
        ]);

        // نسائي
        $women = Subcategory::create(['name' => 'نسائي', 'category_id' => $clothes->id]);
        Product::create([
            'name' => 'فستان صيفي',
            'price' => 55.00,
            'image' => 'dress.jpg',
            'subcategory_id' => $women->id,
            'description' => 'فستان أنيق وخفيف مثالي لفصل الصيف.' // تمت إضافة الوصف
        ]);
        Product::create([
            'name' => 'بلوزة حريرية',
            'price' => 35.99,
            'image' => 'blouse.jpg',
            'subcategory_id' => $women->id,
            'description' => 'بلوزة فاخرة من الحرير الناعم لمظهر راقي.' // تمت إضافة الوصف
        ]);
    }
}
