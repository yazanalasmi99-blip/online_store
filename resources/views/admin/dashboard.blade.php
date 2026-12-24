@extends('layouts.app')

@section('content')
{{-- Breadcrumb Area --}}
<div class="breadcrumb-section breadcrumb-bg">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 offset-lg-2 text-center">
                <div class="breadcrumb-text">
                    <p>لوحة التحكم</p>
                    <h1>إحصائيات المتجر</h1>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Dashboard Content --}}
<div class="admin-section mt-100 mb-150">
    <div class="container">
        <div class="row">

            {{-- القائمة الجانبية للتنقل السريع --}}
            <div class="col-lg-3 col-md-4 mb-4">
                <div class="list-group shadow-sm">
                    <a href="#" class="list-group-item list-group-item-action active" style="background-color: #F28123; border-color: #F28123;">
                        <i class="fas fa-home"></i> الرئيسية
                    </a>
                    {{-- إضافة رابط الطلبات --}}
                    <a href="{{ route('admin.orders.index') }}" class="list-group-item list-group-item-action">
                        <i class="fas fa-shopping-basket"></i> إدارة الطلبات
                    </a>
                    <a href="{{ route('categories.index') }}" class="list-group-item list-group-item-action">
                        <i class="fas fa-list"></i> الأقسام الرئيسية
                    </a>
                    <a href="{{ route('subcategories.index') }}" class="list-group-item list-group-item-action">
                        <i class="fas fa-stream"></i> الأقسام الفرعية
                    </a>
                    <a href="{{ route('products.index') }}" class="list-group-item list-group-item-action">
                        <i class="fas fa-box"></i> المنتجات
                    </a>
                </div>
            </div>

            {{-- منطقة عرض الإحصائيات (Statistics Cards) --}}
            <div class="col-lg-9 col-md-8">
                <div class="row">

                    {{-- بطاقة عدد الطلبات --}}
                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="card text-white bg-info shadow h-100">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="card-title mb-0">إجمالي الطلبات</h6>
                                        <h2 class="mt-2 font-weight-bold">{{ $stats['orders_count'] }}</h2>
                                    </div>
                                    <i class="fas fa-shopping-cart fa-3x opacity-50"></i>
                                </div>
                            </div>
                            <div class="card-footer bg-transparent border-0 text-center">
                                <a href="{{ route('admin.orders.index') }}" class="text-white small text-decoration-none">إدارة الطلبات <i class="fas fa-arrow-circle-left"></i></a>
                            </div>
                        </div>
                    </div>

                    {{-- بطاقة عدد المنتجات --}}
                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="card text-white bg-primary shadow h-100">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="card-title mb-0">إجمالي المنتجات</h6>
                                        <h2 class="mt-2 font-weight-bold">{{ $stats['products_count'] }}</h2>
                                    </div>
                                    <i class="fas fa-box-open fa-3x opacity-50"></i>
                                </div>
                            </div>
                            <div class="card-footer bg-transparent border-0 text-center">
                                <a href="{{ route('products.index') }}" class="text-white small text-decoration-none">عرض التفاصيل <i class="fas fa-arrow-circle-left"></i></a>
                            </div>
                        </div>
                    </div>

                    {{-- بطاقة عدد الأقسام الفرعية --}}
                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="card text-white bg-success shadow h-100">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="card-title mb-0">الأقسام الفرعية</h6>
                                        <h2 class="mt-2 font-weight-bold">{{ $stats['subcategories_count'] }}</h2>
                                    </div>
                                    <i class="fas fa-layer-group fa-3x opacity-50"></i>
                                </div>
                            </div>
                            <div class="card-footer bg-transparent border-0 text-center">
                                <a href="{{ route('subcategories.index') }}" class="text-white small text-decoration-none">عرض التفاصيل <i class="fas fa-arrow-circle-left"></i></a>
                            </div>
                        </div>
                    </div>

                    {{-- بطاقة عدد المستخدمين --}}
                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="card text-white bg-warning shadow h-100">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="card-title mb-0">المستخدمين</h6>
                                        <h2 class="mt-2 font-weight-bold">{{ $stats['users_count'] }}</h2>
                                    </div>
                                    <i class="fas fa-users fa-3x opacity-50"></i>
                                </div>
                            </div>
                            <div class="card-footer bg-transparent border-0 text-center">
                                <span class="text-white small">مشتركين مسجلين</span>
                            </div>
                        </div>
                    </div>

                     {{-- بطاقة الأرباح --}}
                     <div class="col-md-6 col-lg-4 mb-4">
                        <div class="card text-white bg-danger shadow h-100">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="card-title mb-0">إجمالي الأرباح</h6>
                                        <h2 class="mt-2 font-weight-bold">${{ number_format($stats['revenue'], 2) }}</h2>
                                    </div>
                                    <i class="fas fa-dollar-sign fa-3x opacity-50"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                {{-- قسم تعليمات المدير --}}
                <div class="card shadow-sm mt-4 border-0">
                    <div class="card-header bg-white border-bottom-0">
                        <h5 class="mb-0 text-dark font-weight-bold"><i class="fas fa-info-circle text-info"></i> حالة النظام</h5>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-info">
                            مرحباً بك في لوحة التحكم. يمكنك من هنا إدارة كافة محتويات المتجر.
                            <ul>
                                <li>تأكد دائماً من إضافة <strong>القسم الرئيسي</strong> قبل إضافة الأقسام الفرعية.</li>
                                <li>لمتابعة الطلبات الجديدة، انتقل لقسم <strong>إدارة الطلبات</strong>.</li>
                            </ul>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<style>
    .opacity-50 { opacity: 0.5; }
    .card { border-radius: 15px; border: none; }
</style>
@endsection
