<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. جدول الطلبات (الفاتورة الرئيسية)
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            // علاقة مع جدول المستخدمين (One-to-Many)
            // onDelete('cascade') تعني لو حذفنا المستخدم، تُحذف طلباته
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            // بيانات التواصل والشحن الخاصة بهذا الطلب
            $table->string('name');
            $table->string('email');
            $table->string('phone');
            $table->string('address');

            // التفاصيل المالية وحالة الطلب
            $table->decimal('total_amount', 10, 2);
            $table->string('status')->default('pending'); // pending, processing, completed, cancelled

            $table->timestamps();
        });

        // 2. جدول عناصر الطلب (المنتجات داخل السلة)
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();

            // الربط مع جدول الطلبات
            $table->foreignId('order_id')->constrained()->onDelete('cascade');

            // الربط مع جدول المنتجات
            $table->foreignId('product_id')->constrained()->onDelete('cascade');

            // حفظنا الاسم والسعر هنا لضمان التاريخية (لو تغير سعر المنتج لاحقاً لا تتأثر الفواتير القديمة)
            $table->string('product_name');
            $table->integer('quantity');
            $table->decimal('price', 10, 2);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
    }
};
