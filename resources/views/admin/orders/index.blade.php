@extends('layouts.app')

@section('content')
<div class="container" style="margin-top: 150px; margin-bottom: 150px;">
    <div class="row mb-4">
        <div class="col-md-6">
            <h2>إدارة <span class="orange-text">الطلبات الواردة</span></h2>
        </div>
        <div class="col-md-6 text-left">
            <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-right"></i> عودة للوحة التحكم
            </a>
        </div>
    </div>

    <div class="card shadow-lg border-0">
        <div class="card-body">
            @if($orders->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="bg-dark text-white">
                        <tr>
                            <th>رقم الطلب</th>
                            <th>العميل</th>
                            <th>الإجمالي</th>
                            <th>التاريخ</th>
                            <th>الحالة</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($orders as $order)
                            <tr>
                                <td class="font-weight-bold">#{{ $order->id }}</td>
                                <td>
                                    {{ $order->user->name ?? 'زائر' }}<br>
                                    <small class="text-muted">{{ $order->phone }}</small>
                                </td>
                                <td class="text-success font-weight-bold">${{ number_format($order->total_amount, 2) }}</td>
                                <td>{{ $order->created_at->format('Y-m-d') }}</td>
                                <td>
                                    @if($order->status == 'pending')
                                        <span class="badge bg-warning text-dark">قيد الانتظار</span>
                                    @elseif($order->status == 'completed')
                                        <span class="badge bg-success">مكتمل</span>
                                    @elseif($order->status == 'cancelled')
                                        <span class="badge bg-danger">ملغي</span>
                                    @else
                                        <span class="badge bg-info text-dark">{{ $order->status }}</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('admin.orders.show', $order->id) }}" class="btn btn-primary btn-sm rounded-pill px-3">
                                        <i class="fas fa-eye"></i> تفاصيل
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            {{-- Pagination Links --}}
            <div class="d-flex justify-content-center mt-4">
                {{ $orders->links('pagination::bootstrap-4') }}
            </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-shopping-basket fa-3x text-muted mb-3"></i>
                    <h4>لا يوجد طلبات حتى الآن.</h4>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
