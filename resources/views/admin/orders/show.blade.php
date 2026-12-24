@extends('layouts.app')

@section('content')
<div class="container" style="margin-top: 150px; margin-bottom: 150px;">
    <div class="row justify-content-center">
        <div class="col-lg-10">

            {{-- زر العودة --}}
            <div class="mb-3">
                <a href="{{ route('admin.orders.index') }}" class="text-muted text-decoration-none">
                    <i class="fas fa-arrow-right"></i> عودة لقائمة الطلبات
                </a>
            </div>

            <div class="card shadow border-0">
                <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center py-3">
                    <h5 class="mb-0">تفاصيل الفاتورة #{{ $order->id }}</h5>
                    <span class="badge bg-light text-dark">{{ $order->created_at->format('d/m/Y - h:i A') }}</span>
                </div>

                <div class="card-body p-4">

                    {{-- رسالة النجاح --}}
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <div class="row mb-5">
                        <div class="col-md-6 border-end">
                            <h6 class="text-uppercase text-muted mb-3 font-weight-bold">معلومات العميل</h6>
                            <p class="mb-1"><strong>الاسم:</strong> {{ $order->name }}</p>
                            <p class="mb-1"><strong>البريد:</strong> {{ $order->email }}</p>
                            <p class="mb-1"><strong>الهاتف:</strong> {{ $order->phone }}</p>
                            <p class="mb-0"><strong>العنوان:</strong> {{ $order->address }}</p>
                        </div>

                        <div class="col-md-6 ps-md-4 mt-4 mt-md-0">
                            <h6 class="text-uppercase text-muted mb-3 font-weight-bold">إدارة الطلب</h6>

                            {{-- نموذج تحديث الحالة --}}
                            <form action="{{ route('admin.orders.update', $order->id) }}" method="POST" class="bg-light p-3 rounded">
                                @csrf
                                @method('PUT')

                                <label class="form-label small font-weight-bold">تحديث حالة الطلب:</label>
                                <div class="input-group">
                                    <select name="status" class="form-select">
                                        <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>⏳ قيد الانتظار</option>
                                        <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>⚙️ جاري التجهيز</option>
                                        <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>✅ مكتمل</option>
                                        <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>❌ ملغي</option>
                                    </select>
                                    <button type="submit" class="btn btn-warning">تحديث</button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <h5 class="border-bottom pb-3 mb-3">المنتجات المطلوبة</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered text-center">
                            <thead class="bg-light">
                                <tr>
                                    <th>#</th>
                                    <th>المنتج</th>
                                    <th>سعر الوحدة</th>
                                    <th>الكمية</th>
                                    <th>الإجمالي</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->items as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td class="text-start">{{ $item->product_name }}</td>
                                        <td>${{ number_format($item->price, 2) }}</td>
                                        <td>{{ $item->quantity }}</td>
                                        <td class="font-weight-bold">${{ number_format($item->price * $item->quantity, 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr class="bg-light">
                                    <th colspan="4" class="text-end text-uppercase">المجموع الكلي</th>
                                    <th class="text-success fs-5">${{ number_format($order->total_amount, 2) }}</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <div class="text-center mt-5 no-print">
                        <button onclick="window.print()" class="btn btn-outline-dark btn-lg">
                            <i class="fas fa-print"></i> طباعة الفاتورة
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    @media print {
        .no-print, .top-header-area, .footer-area, .breadcrumb-section { display: none !important; }
        .card { border: none !important; shadow: none !important; }
    }
</style>
@endsection
