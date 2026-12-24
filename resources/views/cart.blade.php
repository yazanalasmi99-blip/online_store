@extends('layouts.app')

@section('content')
    <div class="breadcrumb-section breadcrumb-bg">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 offset-lg-2 text-center">
                    <div class="breadcrumb-text">
                        <p>Fresh and Organic</p>
                        <h1>سلة المشتريات</h1>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="cart-section mt-150 mb-150">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 col-md-12">
                    <div class="cart-table-wrap">
                        <table class="cart-table">
                            <thead class="cart-table-head">
                                <tr class="text-center">
                                    <th><i class="fas fa-trash-alt"></i></th>
                                    <th>الصورة</th>
                                    <th>المنتج</th>
                                    <th>السعر</th>
                                    <th>الكمية</th>
                                    <th>المجموع</th>
                                </tr>
                            </thead>
                            <tbody>
                                {{-- التحقق من وجود منتجات في السلة (Session) --}}
                                @if(session('cart'))
                                    @foreach(session('cart') as $id => $details)
                                        {{-- إضافة data-id للسطر لتسهيل الوصول إليه عبر jQuery --}}
                                        <tr class="table-body-row text-center" data-id="{{ $id }}">
                                            <td class="product-remove">
                                                {{-- زر الحذف مرتبط بـ Class معين للـ jQuery --}}
                                                <a href="#" class="remove-from-cart text-danger">
                                                    <i class="far fa-window-close"></i>
                                                </a>
                                            </td>

                                            <td class="product-image">
                                                @php
                                                    $imgSrc = $details['image'];
                                                    if (!Str::startsWith($imgSrc, ['http', 'asset', '/'])) {
                                                        if (file_exists(public_path('assets/img/products/' . $imgSrc))) {
                                                            $imgSrc = asset('assets/img/products/' . $imgSrc);
                                                        } else {
                                                            $imgSrc = asset('storage/' . $imgSrc);
                                                        }
                                                    }
                                                @endphp

                                                <img src="{{ $imgSrc }}"
                                                     alt="{{ $details['name'] }}"
                                                     style="width: 50px; height: 50px; object-fit: cover;">
                                            </td>

                                            <td class="product-name">{{ $details['name'] }}</td>
                                            <td class="product-price">${{ number_format($details['price'], 2) }}</td>
                                            <td class="product-quantity">
                                                {{-- إضافة Class "update-cart" ليتم التقاط الحدث عند التغيير --}}
                                                <input type="number" value="{{ $details['quantity'] }}" min="1" class="form-control update-cart quantity" style="width: 80px; margin: 0 auto;">
                                            </td>
                                            <td class="product-total">${{ number_format($details['price'] * $details['quantity'], 2) }}</td>
                                        </tr>
                                    @endforeach
                                @else
                                    <tr>
                                        <td colspan="6" class="text-center py-5">
                                            <h3>سلتك فارغة حالياً!</h3>
                                            <a href="{{ route('home') }}" class="boxed-btn mt-3">تصفح المنتجات</a>
                                        </td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="total-section">
                        <table class="total-table">
                            <thead class="total-table-head">
                                <tr class="table-total-row">
                                    <th>إجمالي الفاتورة</th>
                                    <th>السعر</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="total-data">
                                    <td><strong>المجموع: </strong></td>
                                    <td>${{ number_format($total, 2) }}</td>
                                </tr>
                            </tbody>
                        </table>
                        <div class="cart-buttons">
                            <a href="{{ route('home') }}" class="boxed-btn">تابع التسوق</a>
                            <a href="{{ route('orders.create') }}" class="boxed-btn black">إتمام الدفع</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{--
        سكربت jQuery للتعامل مع تحديث الكمية والحذف دون إعادة تحميل الصفحة يدوياً
        هذا يطبق مفهوم AJAX لتحسين تجربة المستخدم
    --}}
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
    <script type="text/javascript">

        // عند تغيير القيمة في حقل الكمية
        $(".update-cart").change(function (e) {
            e.preventDefault();

            var ele = $(this);

            $.ajax({
                url: '{{ route('cart.update') }}',
                method: "patch", // نستخدم PATCH حسب معايير RESTful لتعديل جزء من البيانات
                data: {
                    _token: '{{ csrf_token() }}', // رمز الحماية CSRF ضروري جداً في لارفيل
                    id: ele.parents("tr").attr("data-id"), // جلب معرف المنتج من السطر
                    quantity: ele.parents("tr").find(".quantity").val() // جلب الكمية الجديدة
                },
                success: function (response) {
                    window.location.reload(); // إعادة تحميل الصفحة لتحديث الأسعار والمجاميع
                }
            });
        });

        // عند الضغط على زر الحذف
        $(".remove-from-cart").click(function (e) {
            e.preventDefault();

            var ele = $(this);

            if(confirm("هل أنت متأكد من حذف هذا المنتج من السلة؟")) {
                $.ajax({
                    url: '{{ route('cart.remove') }}',
                    method: "DELETE", // نستخدم DELETE للحذف
                    data: {
                        _token: '{{ csrf_token() }}',
                        id: ele.parents("tr").attr("data-id")
                    },
                    success: function (response) {
                        window.location.reload();
                    }
                });
            }
        });

    </script>
@endsection
