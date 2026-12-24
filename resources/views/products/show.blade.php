@extends('layouts.app')

@section('content')
    {{-- قسم العنوان العلوي (Breadcrumb) --}}
    <div class="breadcrumb-section breadcrumb-bg">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 offset-lg-2 text-center">
                    <div class="breadcrumb-text">
                        <p>تفاصيل المنتج</p>
                        <h1>{{ $product->name }}</h1>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- قسم عرض تفاصيل المنتج --}}
    <div class="single-product mt-150 mb-150">
        <div class="container">
            <div class="row">
                <div class="col-md-5">
                    <div class="single-product-img">
                        {{--
                            تعديل هام:
                            استخدام $product->image_url لضمان ظهور الصورة سواء كانت قديمة أو جديدة.
                        --}}
                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}">
                    </div>
                </div>

                <div class="col-md-7">
                    <div class="single-product-content">
                        <h3>{{ $product->name }}</h3>
                        <p class="single-product-pricing"><span>السعر</span> ${{ number_format($product->price, 2) }}</p>
                        <p>{{ $product->description }}</p>

                        <div class="single-product-form">
                            {{-- نموذج إضافة الكمية للسلة --}}
                            <form action="{{ route('cart.add', $product->id) }}" method="POST">
                                @csrf
                                <input type="number" name="quantity" placeholder="1" value="1" min="1">
                                <button type="submit" class="cart-btn" style="border:none; cursor:pointer;">
                                    <i class="fas fa-shopping-cart"></i> أضف للسلة
                                </button>
                            </form>

                            <p class="mt-3"><strong>القسم: </strong> {{ $product->subcategory->name ?? 'غير محدد' }}</p>
                        </div>

                        <h4>مشاركة:</h4>
                        <ul class="product-share">
                            <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                            <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                            <li><a href="#"><i class="fab fa-google-plus-g"></i></a></li>
                            <li><a href="#"><i class="fab fa-linkedin-in"></i></a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
