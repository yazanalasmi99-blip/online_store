<?php

namespace App\Http\Controllers;

use App\Models\Category; // استدعاء الموديل
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    // دالة عرض الصفحة الرئيسية للوحة تحكم الأقسام (الجدول)
    public function index()
    {
        // جلب جميع الأقسام من قاعدة البيانات بشكل بسيط
        $categories = Category::all();

        // إرسال البيانات إلى صفحة عرض الجدول (سننشئها في الخطوة الثالثة)
        // لاحظ أننا غيرنا اسم ملف العرض من 'welcome' إلى 'categories.index'
        return view('categories.index', compact('categories'));
    }

    // لعرض الصفحة التي تحتوي على الفورم (Form)
public function create()
{
    return view('categories.create');
}

// لاستقبال البيانات وتخزينها
public function store(Request $request)
{
    // 1. التحقق من البيانات (Validation)
    $request->validate([
        'name' => 'required|min:3',
        'icon' => 'required'
    ]);

    // 2. الحفظ في قاعدة البيانات
    Category::create([
        'name' => $request->name,
        'icon' => $request->icon
    ]);

    // 3. العودة للصفحة الرئيسية مع رسالة نجاح
    return redirect('/')->with('success', 'تم إضافة القسم بنجاح!');
}

/**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // 1. البحث عن القسم المطلوب حذفه باستخدام المعرف (id)
        $category = Category::find($id);

        // التأكد من وجود القسم قبل محاولة حذفه
        if (!$category) {
             return redirect()->route('categories.index')
                            ->with('error', 'هذا القسم غير موجود!');
        }

        // 2. حذف القسم من قاعدة البيانات
        // ملاحظة هامة: بما أننا أعددنا العلاقات في قاعدة البيانات،
        // سيؤدي هذا غالباً إلى حذف الأقسام الفرعية والمنتجات المرتبطة به أيضاً (Cascade Delete)
        // أو سيفشل إذا لم تكن خاصية Cascade مفعلة، وهذا يحمي البيانات.
        // سنجرب الحذف المباشر الآن.
        $category->delete();

        // 3. العودة لصفحة الجدول مع رسالة نجاح
        return redirect()->route('categories.index')
                         ->with('success', 'تم حذف القسم بنجاح!');
    }
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        // 1. البحث عن القسم المراد تعديله باستخدام الـ id
        $category = Category::find($id);

        // التأكد من وجوده
        if (!$category) {
            return redirect()->route('categories.index')->with('error', 'القسم غير موجود');
        }

        // 2. فتح صفحة التعديل وإرسال بيانات القسم إليها
        return view('categories.edit', compact('category'));
    }
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // 1. التحقق من البيانات القادمة (Validation)
        $request->validate([
            'name' => 'required|min:3|max:50',
            'icon' => 'required|min:2'
        ]);

        // 2. البحث عن القسم وتحديث بياناته
        $category = Category::find($id);

        if (!$category) {
             return redirect()->route('categories.index')->with('error', 'القسم غير موجود');
        }

        $category->update([
            'name' => $request->name,
            'icon' => $request->icon
        ]);

        // 3. العودة لصفحة الجدول مع رسالة نجاح
        return redirect()->route('categories.index')
                         ->with('success', 'تم تعديل بيانات القسم بنجاح!');
    }

}
