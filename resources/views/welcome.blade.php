@extends('layouts.app')

@section('content')
<div class="product-section mt-150 mb-150">
    <div class="container">

        {{-- حلقة تكرار لعرض الأقسام الرئيسية --}}
        @foreach($categories as $category)
            <div class="row">
                <div class="col-lg-8 offset-lg-2 text-center">
                    <div class="section-title">
                        <h3><span class="orange-text">{{ $category->name }}</span></h3>
                        <p>تصفح أحدث المنتجات في قسم {{ $category->name }}</p>
                    </div>
                </div>
            </div>

            {{-- حلقة تكرار للأقسام الفرعية داخل كل قسم رئيسي --}}
            @foreach($category->subcategories as $subcategory)
                @if($subcategory->products->count() > 0) {{-- عرض القسم الفرعي فقط إذا كان يحتوي على منتجات --}}
                    <div class="row mb-4 mt-5">
                        <div class="col-12 border-bottom">
                            <h4 class="pb-2"><i class="fas {{ $category->icon }} orange-text"></i> {{ $subcategory->name }}</h4>
                        </div>
                    </div>

                    <div class="row mb-5">
                        {{-- عرض المنتجات التابعة للقسم الفرعي --}}
                        @foreach($subcategory->products as $product)
                            <div class="col-lg-4 col-md-6 text-center">
                                <div class="single-product-item shadow-sm p-3 mb-5 bg-white rounded h-100">
                                    <div class="product-image">
                                        <a href="{{ route('product.show', $product->id) }}">
                                            {{--
                                                تعديل هام للمناقشة:
                                                استخدمنا $product->image_url بدلاً من كتابة المسار يدوياً.
                                                هذه الخاصية (Accessor) موجودة في الموديل وتقوم تلقائياً بتحديد ما إذا كانت الصورة
                                                موجودة في مجلد الأصول (assets) أو تم رفعها للتخزين (storage).
                                            --}}
                                            <img src="{{ $product->image_url }}"
                                                 alt="{{ $product->name }}"
                                                 style="height: 250px; object-fit: cover; width: 100%;">
                                        </a>
                                    </div>
                                    <div class="product-content p-3">
                                        <h3>{{ $product->name }}</h3>
                                        <p class="product-price"><span>السعر</span> {{ $product->price }}$ </p>

                                        {{--
                                            تصحيح الخطأ: إزالة background: none ليظهر الزر بلونه البرتقالي
                                            View Layer Fix
                                        --}}
                                        <form action="{{ route('cart.add', $product->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="cart-btn" style="border: none; cursor: pointer;">
                                                <i class="fas fa-shopping-cart"></i> أضف للسلة
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            @endforeach
        @endforeach
    </div>
</div>
@endsection
