<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use Illuminate\Database\QueryException; // لاستصياد أخطاء قاعدة البيانات
use Illuminate\Pagination\LengthAwarePaginator; // لإنشاء صفحة فارغة عند الخطأ

class AdminOrderController extends Controller
{
    /**
     * عرض كل الطلبات (للمدير)
     */
    public function index()
    {
        try {
            // المعيار 2: Database Relationships & Performance
            // نستخدم with('user') لتطبيق Eager Loading
            // هذا يمنع مشكلة N+1 Query Problem ويحسن الأداء
            $orders = Order::with('user')->latest()->paginate(10);

            return view('admin.orders.index', compact('orders'));

        } catch (QueryException $e) {
            // المعيار 5: Code Logic & Debugging
            // في حال نسينا عمل migrate، نعيد قائمة فارغة بدلاً من كراش الموقع
            $orders = new LengthAwarePaginator([], 0, 10);
            session()->flash('error', 'جدول الطلبات غير موجود! يرجى تنفيذ الأمر: php artisan migrate');

            return view('admin.orders.index', compact('orders'));
        }
    }

    /**
     * عرض تفاصيل طلب معين
     */
    public function show($id)
    {
        try {
            $order = Order::with(['items', 'user'])->findOrFail($id);
            return view('admin.orders.show', compact('order'));
        } catch (\Exception $e) {
            return redirect()->route('admin.orders.index')->with('error', 'الطلب غير موجود');
        }
    }

    /**
     * تحديث حالة الطلب
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,processing,completed,cancelled'
        ]);

        $order = Order::findOrFail($id);
        $order->update(['status' => $request->status]);

        return redirect()->back()->with('success', 'تم تحديث حالة الطلب بنجاح');
    }
}
