@extends('layouts.app')

@section('content')
{{-- Breadcrumb --}}
<div class="breadcrumb-section breadcrumb-bg">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 offset-lg-2 text-center">
                <div class="breadcrumb-text">
                    <p>سجل المشتريات</p>
                    <h1>طلباتي السابقة</h1>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container" style="margin-top: 100px; margin-bottom: 100px;">
    <div class="row">
        <div class="col-lg-12">
            <div class="card shadow border-0">
                <div class="card-body p-4">
                    @if($orders->count() > 0)
                        <table class="table table-hover text-center align-middle">
                            <thead class="thead-dark">
                                <tr>
                                    <th>رقم الطلب</th>
                                    <th>تاريخ الطلب</th>
                                    <th>الحالة</th>
                                    <th>إجمالي الفاتورة</th>
                                    <th>عرض التفاصيل</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($orders as $order)
                                    <tr>
                                        <td><strong>#{{ $order->id }}</strong></td>
                                        <td>{{ $order->created_at->format('Y-m-d') }}</td>
                                        <td>
                                            @if($order->status == 'completed')
                                                <span class="badge bg-success rounded-pill px-3">مكتمل</span>
                                            @elseif($order->status == 'cancelled')
                                                <span class="badge bg-danger rounded-pill px-3">ملغي</span>
                                            @else
                                                <span class="badge bg-warning text-dark rounded-pill px-3">{{ $order->status }}</span>
                                            @endif
                                        </td>
                                        <td class="text-orange font-weight-bold">${{ number_format($order->total_amount, 2) }}</td>
                                        <td>
                                            <a href="{{ route('my.orders.show', $order->id) }}" class="boxed-btn" style="padding: 8px 20px; font-size: 14px;">
                                                عرض الفاتورة
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                        {{-- Pagination --}}
                        <div class="mt-4 d-flex justify-content-center">
                            {{ $orders->links('pagination::bootstrap-4') }}
                        </div>
                    @else
                        <div class="text-center py-5">
                            <h3>لا توجد طلبات سابقة.</h3>
                            <a href="{{ route('shop') }}" class="boxed-btn mt-3">ابدأ التسوق الآن</a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
