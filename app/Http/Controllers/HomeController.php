<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category; // استيراد موديل الأقسام

class HomeController extends Controller
{
    /**
     * عرض الصفحة الرئيسية للموقع
     */
    public function index()
    {
        // جلب كافة الأقسام الرئيسية مع أقسامها الفرعية ومنتجاتها
        // نستخدم with لتحسين الأداء (Eager Loading)
        $categories = Category::with(['subcategories.products'])->get();

        // إرسال البيانات إلى صفحة welcome
        return view('welcome', compact('categories'));
    }

    /**
     * عرض صفحة من نحن
     */
    public function about()
    {
        return view('pages.about');
    }

    /**
     * عرض صفحة تواصل معنا
     */
    public function contact()
    {
        return view('pages.contact');
    }
}
