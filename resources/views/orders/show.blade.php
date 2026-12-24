@extends('layouts.app')

@section('content')
<div class="breadcrumb-section breadcrumb-bg">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 offset-lg-2 text-center">
                <div class="breadcrumb-text">
                    <p>تفاصيل الفاتورة</p>
                    <h1>الطلب #{{ $order->id }}</h1>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container" style="margin-top: 100px; margin-bottom: 100px;">
    <div class="row">
        <div class="col-lg-8 offset-lg-2">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-dark text-white text-center py-3">
                    <h5 class="mb-0 text-white">تفاصيل الطلب</h5>
                </div>
                <div class="card-body p-5">

                    <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
                        <div>
                            <h6 class="text-muted">حالة الطلب:</h6>
                            @if($order->status == 'completed')
                                <h4 class="text-success"><i class="fas fa-check-circle"></i> مكتمل</h4>
                            @else
                                <h4 class="text-warning">{{ $order->status }}</h4>
                            @endif
                        </div>
                        <div class="text-right">
                            <h6 class="text-muted">تاريخ الطلب:</h6>
                            <p class="font-weight-bold">{{ $order->created_at->format('d/m/Y') }}</p>
                        </div>
                    </div>

                    <h5 class="mb-3 orange-text">المنتجات:</h5>
                    <table class="table table-bordered">
                        <thead class="bg-light">
                            <tr>
                                <th>المنتج</th>
                                <th class="text-center">السعر</th>
                                <th class="text-center">الكمية</th>
                                <th class="text-center">المجموع</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->items as $item)
                            <tr>
                                <td>{{ $item->product_name }}</td>
                                <td class="text-center">${{ number_format($item->price, 2) }}</td>
                                <td class="text-center">{{ $item->quantity }}</td>
                                <td class="text-center font-weight-bold">${{ number_format($item->price * $item->quantity, 2) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="3" class="text-right">الإجمالي الكلي</th>
                                <th class="text-center bg-light text-success fs-5">${{ number_format($order->total_amount, 2) }}</th>
                            </tr>
                        </tfoot>
                    </table>

                    <div class="row mt-4">
                        <div class="col-md-6">
                             <h6 class="orange-text">عنوان التوصيل:</h6>
                             <p class="mb-1">{{ $order->address }}</p>
                             <p class="mb-1">الهاتف: {{ $order->phone }}</p>
                        </div>
                    </div>

                    <div class="text-center mt-5">
                        <a href="{{ route('my.orders') }}" class="boxed-btn black">عودة للقائمة</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
