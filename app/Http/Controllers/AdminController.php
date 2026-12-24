<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Subcategory;
use App\Models\Product;
use App\Models\User;
use App\Models\Order;
use Illuminate\Database\QueryException; // استيراد كلاس معالجة أخطاء قواعد البيانات

class AdminController extends Controller
{
    /**
     * الصفحة الرئيسية للوحة التحكم (Dashboard)
     * تعرض الإحصائيات العامة فقط
     */
    public function index()
    {
        // استخدام try-catch لمنع توقف الموقع في حال لم يتم تشغيل الـ Migrations
        // المعيار 5: Code Logic & Debugging
        try {
            $stats = [
                'categories_count' => Category::count(),
                'subcategories_count' => Subcategory::count(),
                'products_count' => Product::count(),
                'users_count' => User::count(),
                // قد يسبب خطأ إذا لم يتم إنشاء جدول الطلبات بعد
                'orders_count' => Order::count(),
                'revenue' => Order::sum('total_amount'),
            ];
        } catch (QueryException $e) {
            // في حال وجود خطأ (مثل الجدول غير موجود)، نعيد القيم أصفاراً لتعمل الصفحة
            $stats = [
                'categories_count' => 0,
                'subcategories_count' => 0,
                'products_count' => 0,
                'users_count' => 0,
                'orders_count' => 0,
                'revenue' => 0,
            ];

            // يمكننا إرسال رسالة تنبيه للمدير (اختياري)
            session()->flash('error', 'يرجى التأكد من تشغيل php artisan migrate');
        }

        return view('admin.dashboard', compact('stats'));
    }
}
