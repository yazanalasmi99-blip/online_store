<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB; // لاستخدام Transactions
use App\Models\Order;
use App\Models\OrderItem;

class OrderController extends Controller
{
    /**
     * 1. عرض صفحة إتمام الطلب (Checkout Page)
     * المعيار: MVC (View rendering)
     */
    public function create()
    {
        // جلب السلة من الجلسة
        $cart = session()->get('cart');

        // إذا كانت السلة فارغة، نمنع المستخدم من دخول صفحة الدفع
        if(!$cart || count($cart) == 0) {
            return redirect()->route('shop')->with('error', 'السلة فارغة!');
        }

        // حساب المجموع الكلي
        $total = 0;
        foreach($cart as $id => $details) {
            $total += $details['price'] * $details['quantity'];
        }

        return view('checkout', compact('cart', 'total'));
    }

    /**
     * 2. حفظ الطلب في قاعدة البيانات (Store Order)
     * المعيار: Database Transactions & Eloquent Relationships
     */
    public function store(Request $request)
    {
        // أ. التحقق من صحة البيانات (Validation)
        $request->validate([
            'name' => 'required|string',
            'phone' => 'required|string',
            'address' => 'required|string',
        ]);

        $cart = session()->get('cart');

        if(!$cart) {
            return redirect()->route('shop');
        }

        // حساب المجموع مرة أخرى للتأكيد (Security best practice)
        $total = 0;
        foreach($cart as $details) {
            $total += $details['price'] * $details['quantity'];
        }

        // ب. بدء الـ Transaction لضمان سلامة البيانات (إما حفظ الكل أو تراجع الكل)
        DB::beginTransaction();

        try {
            // 1. إنشاء سجل الطلب الرئيسي
            $order = Order::create([
                'user_id' => Auth::id(), // ربط الطلب بالمستخدم الحالي
                'name' => $request->name,
                'email' => Auth::user()->email,
                'phone' => $request->phone,
                'address' => $request->address,
                'total_amount' => $total,
                'status' => 'pending'
            ]);

            // 2. نقل المنتجات من السلة (Session) إلى جدول تفاصيل الطلب (Database)
            foreach($cart as $id => $details) {
                OrderItem::create([
                    'order_id' => $order->id, // المفتاح الأجنبي
                    'product_id' => $id,
                    'product_name' => $details['name'],
                    'quantity' => $details['quantity'],
                    'price' => $details['price']
                ]);
            }

            // 3. تفريغ السلة بعد نجاح الطلب
            session()->forget('cart');

            // اعتماد العملية في قاعدة البيانات
            DB::commit();

            return redirect()->route('home')->with('success', 'تم استلام طلبك بنجاح! رقم الطلب: #' . $order->id);

        } catch (\Exception $e) {
            // التراجع في حال حدوث أي خطأ برمجي
            DB::rollBack();
            return redirect()->back()->with('error', 'حدث خطأ أثناء المعالجة، يرجى المحاولة مرة أخرى.');
        }
    }

    /**
     * 3. عرض قائمة طلبات المستخدم الحالي (My Orders)
     * المعيار: Eloquent Relationships (User hasMany Orders)
     */
    public function index()
    {
        // نستخدم العلاقة orders() المعرفة في موديل User لجلب طلبات هذا المستخدم فقط
        $orders = Auth::user()->orders()->latest()->paginate(5);
        return view('orders.index', compact('orders'));
    }

    /**
     * 4. عرض تفاصيل طلب معين (Show Order)
     */
    public function show($id)
    {
        // نستخدم findOrFail للبحث، ونتأكد أن الطلب يتبع للمستخدم الحالي (Security check)
        $order = Auth::user()->orders()->with('items')->findOrFail($id);
        return view('orders.show', compact('order'));
    }
}
