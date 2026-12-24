<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product; // لاستيراد موديل المنتج للبحث عنه
use Illuminate\Support\Facades\Session; // لاستخدام السلة المؤقتة (Session)

class CartController extends Controller
{

    /**
     * عرض صفحة سلة المشتريات
     */
    public function index()
    {
        // 1. جلب بيانات السلة من الـ Session
        $cart = session()->get('cart', []);

        // 2. حساب المجموع الكلي للفاتورة
        $total = 0;
        foreach($cart as $id => $details) {
            $total += $details['price'] * $details['quantity'];
        }

        // 3. إرسال السلة والمجموع إلى صفحة العرض
        return view('cart', compact('cart', 'total'));
    }

    /**
     * دالة إضافة منتج إلى السلة
     */
    public function addToCart(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $cart = session()->get('cart', []);
        $quantity = $request->input('quantity', 1);

        if(isset($cart[$id])) {
            $cart[$id]['quantity'] += $quantity;
        } else {
            $cart[$id] = [
                "name" => $product->name,
                "quantity" => $quantity,
                "price" => $product->price,
                "image" => $product->image
            ];
        }

        session()->put('cart', $cart);
        return redirect()->back()->with('success', 'تمت إضافة المنتج إلى السلة بنجاح!');
    }

    /**
     * دالة تحديث الكمية (AJAX)
     * تستقبل ID والكمية الجديدة
     */
    public function update(Request $request)
    {
        if($request->id && $request->quantity){
            $cart = session()->get('cart');

            // تحديث الكمية للعنصر المحدد
            $cart[$request->id]["quantity"] = $request->quantity;

            // حفظ التعديل في الجلسة
            session()->put('cart', $cart);

            session()->flash('success', 'تم تحديث السلة بنجاح');
        }
    }

    /**
     * دالة حذف منتج من السلة (AJAX)
     */
    public function remove(Request $request)
    {
        if($request->id) {
            $cart = session()->get('cart');

            if(isset($cart[$request->id])) {
                // إزالة العنصر من المصفوفة
                unset($cart[$request->id]);

                // حفظ التعديل
                session()->put('cart', $cart);
            }

            session()->flash('success', 'تم حذف المنتج من السلة');
        }
    }
}
