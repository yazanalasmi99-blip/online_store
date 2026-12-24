@extends('layouts.app')

@section('content')
    <div class="breadcrumb-section breadcrumb-bg">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 offset-lg-2 text-center">
                    <div class="breadcrumb-text">
                        <p>Fresh & Tasty</p>
                        {{-- تحديث العنوان بناءً على البحث --}}
                        @if(request('search'))
                            <h1>نتائج البحث عن: "{{ request('search') }}"</h1>
                        @elseif(request('category'))
                            @php
                                // محاولة جلب اسم القسم للعرض
                                $currentCategory = $categories->where('id', request('category'))->first();
                            @endphp
                            <h1>قسم: {{ $currentCategory->name ?? 'المنتجات' }}</h1>
                        @else
                            <h1>المتجر</h1>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="product-section mt-150 mb-150">
        <div class="container">

            <div class="row">
                <div class="col-md-12">
                    <div class="product-filters">
                        <ul>
                            {{-- رابط لعرض الكل --}}
                            <li class="{{ (!request('category') && !request('search')) ? 'active' : '' }}">
                                <a href="{{ route('shop') }}" style="color: inherit; text-decoration: none;">الكل</a>
                            </li>

                            {{-- روابط الأقسام (فلترة) --}}
                            @foreach($categories as $category)
                                <li class="{{ request('category') == $category->id ? 'active' : '' }}">
                                    <a href="{{ route('shop', ['category' => $category->id]) }}" style="color: inherit; text-decoration: none;">
                                        {{ $category->name }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>

            <div class="row product-lists">
                @forelse($products as $product)
                    <div class="col-lg-4 col-md-6 text-center">
                        <div class="single-product-item">
                            <div class="product-image">
                                <a href="{{ route('product.show', $product->id) }}">
                                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" style="height: 250px; object-fit: cover;">
                                </a>
                            </div>
                            <h3>{{ $product->name }}</h3>
                            <p class="product-price"><span>القسم: {{ $product->subcategory->name ?? '' }}</span> ${{ $product->price }} </p>

                            <form action="{{ route('cart.add', $product->id) }}" method="POST">
                                @csrf
                                {{-- التأكد من أن التنسيق متسق مع الصفحة الرئيسية --}}
                                <button type="submit" class="cart-btn" style="border:none; cursor:pointer;">
                                    <i class="fas fa-shopping-cart"></i> أضف للسلة
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center">
                        <div class="alert alert-warning">
                            @if(request('search'))
                                <h3>عذراً، لا توجد منتجات تطابق بحثك عن "{{ request('search') }}".</h3>
                                <a href="{{ route('shop') }}" class="btn btn-dark mt-3">عرض كل المنتجات</a>
                            @else
                                <h3>لا توجد منتجات في هذا القسم حالياً.</h3>
                            @endif
                        </div>
                    </div>
                @endforelse
            </div>

            <div class="row">
                <div class="col-lg-12 text-center">
                    <div class="pagination-wrap">
                        {{ $products->appends(request()->query())->links('pagination::bootstrap-4') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
