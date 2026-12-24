<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Subcategory;
use App\Models\Category; // استدعاء موديل الأقسام
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /**
     * دالة عرض صفحة المتجر العامة (Shop Page)
     * تقوم بعرض المنتجات مع التصفية حسب القسم أو البحث
     */
    public function shop(Request $request)
    {
        // نبدأ استعلام المنتجات
        $query = Product::with('subcategory');

        // 1. تصفية حسب القسم (Category Filter)
        if ($request->has('category')) {
            $query->whereHas('subcategory', function ($q) use ($request) {
                $q->where('category_id', $request->category);
            });
        }

        // 2. تصفية حسب البحث (Search Logic) - مضافة حديثاً
        if ($request->has('search') && $request->search != null) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('name', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('description', 'LIKE', "%{$searchTerm}%");
            });
        }

        // جلب المنتجات مع تقسيم الصفحات (Pagination)
        // append(request()->query()) تحافظ على فلاتر البحث عند الانتقال للصفحة الثانية
        $products = $query->paginate(9)->appends(request()->query());

        // جلب الأقسام لعرضها في فلاتر الصفحة
        $categories = Category::all();

        return view('shop', compact('products', 'categories'));
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::with('subcategory')->paginate(10);
        return view('products.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $subcategories = Subcategory::all();
        return view('products.create', compact('subcategories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'description' => 'required|string',
            'subcategory_id' => 'required|exists:subcategories,id',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048', // Validation for image
        ]);

        $data = $request->except('image');

        // Handle File Upload
        if ($request->hasFile('image')) {
            // Store in storage/app/public/products
            $path = $request->file('image')->store('products', 'public');
            $data['image'] = $path;
        }

        Product::create($data);

        return redirect()->route('products.index')->with('success', 'تم إضافة المنتج بنجاح');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $product = Product::findOrFail($id);
        return view('products.show', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $product = Product::findOrFail($id);
        $subcategories = Subcategory::all();
        return view('products.edit', compact('product', 'subcategories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'description' => 'required|string',
            'subcategory_id' => 'required|exists:subcategories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $product = Product::findOrFail($id);
        $data = $request->except('image');

        // Handle Image Update
        if ($request->hasFile('image')) {
            // Delete old image if it exists in storage
            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }

            $path = $request->file('image')->store('products', 'public');
            $data['image'] = $path;
        }

        $product->update($data);

        return redirect()->route('products.index')->with('success', 'تم تحديث المنتج بنجاح');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $product = Product::findOrFail($id);

        // Delete image from storage
        if ($product->image && Storage::disk('public')->exists($product->image)) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()->route('products.index')->with('success', 'تم حذف المنتج بنجاح');
    }
}
