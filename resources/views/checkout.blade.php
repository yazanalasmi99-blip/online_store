@extends('layouts.app')

@section('content')
<div class="breadcrumb-section breadcrumb-bg">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 offset-lg-2 text-center">
                <div class="breadcrumb-text">
                    <p>أنهِ طلبك الآن</p>
                    <h1>إتمام الشراء</h1>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="checkout-section mt-150 mb-150">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <div class="checkout-accordion-wrap">
                    <div class="accordion" id="accordionExample">
                        <div class="card single-accordion">
                            <div class="card-header" id="headingOne">
                                <h5 class="mb-0">
                                    <button class="btn btn-link" type="button" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                        عنوان الشحن والفاتورة
                                    </button>
                                </h5>
                            </div>

                            <div id="collapseOne" class="collapse show" aria-labelledby="headingOne" data-parent="#accordionExample">
                                <div class="card-body">
                                    <div class="billing-address-form">
                                        <form action="{{ route('orders.store') }}" method="POST">
                                            @csrf
                                            <p><input type="text" name="name" placeholder="الاسم الكامل" value="{{ Auth::user()->name }}" required></p>
                                            <p><input type="email" name="email" placeholder="البريد الإلكتروني" value="{{ Auth::user()->email }}" readonly></p>
                                            <p><input type="text" name="address" placeholder="العنوان بالتفصيل" required></p>
                                            <p><input type="tel" name="phone" placeholder="رقم الهاتف" required></p>
                                            <p><textarea name="notes" id="bill" cols="30" rows="10" placeholder="ملاحظات إضافية حول التوصيل"></textarea></p>

                                            <button type="submit" class="boxed-btn">تأكيد الطلب</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="order-details-wrap">
                    <table class="order-details">
                        <thead>
                            <tr>
                                <th>تفاصيل طلبك</th>
                                <th>السعر</th>
                            </tr>
                        </thead>
                        <tbody class="order-details-body">
                            <tr>
                                <td>المنتج</td>
                                <td>المجموع</td>
                            </tr>
                            @foreach($cart as $item)
                            <tr>
                                <td>{{ $item['name'] }} (x{{ $item['quantity'] }})</td>
                                <td>${{ number_format($item['price'] * $item['quantity'], 2) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tbody class="checkout-details">
                            <tr>
                                <td>الإجمالي</td>
                                <td>${{ number_format($total, 2) }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
