<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View; // استيراد View
use App\Models\Category; // استيراد موديل الأقسام

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // مشاركة متغير $shareCategories مع جميع الواجهات (Views)
        // هذا يسمح لنا باستخدام هذا المتغير في الهيدر (layouts/app.blade.php) دون الحاجة لتمريره من كل كونترولر
        try {
            // نستخدم try/catch لتجنب الأخطاء عند تنفيذ الـ migrations لأول مرة
            if (\Illuminate\Support\Facades\Schema::hasTable('categories')) {
                View::share('shareCategories', Category::all());
            }
        } catch (\Exception $e) {
            // تجاهل الخطأ في حال لم تكن الجداول منشأة بعد
        }
    }
}
