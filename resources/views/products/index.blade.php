@extends('layouts.app')

@section('content')
<div class="container" style="margin-top: 150px; margin-bottom: 150px;">
    <div class="row mb-4">
        <div class="col-md-6">
            <h2>إدارة <span class="orange-text">المنتجات</span></h2>
        </div>
        <div class="col-md-6 text-left">
            <a href="{{ route('products.create') }}" class="boxed-btn">
                <i class="fas fa-plus"></i> إضافة منتج جديد
            </a>
            <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary ms-2">لوحة التحكم</a>
        </div>
    </div>

    {{-- رسالة النجاح عند الحذف أو الإضافة --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-hover table-bordered align-middle">
                <thead class="thead-dark">
                    <tr>
                        <th>#</th>
                        <th>الصورة</th>
                        <th>اسم المنتج</th>
                        <th>السعر</th>
                        <th>القسم الفرعي</th>
                        <th>العمليات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                {{-- استخدام Accessor لعرض الصورة بشكل صحيح سواء كانت مخزنة محلياً أو رابط خارجي --}}
                                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" style="width: 60px; height: 60px; object-fit: cover; border-radius: 5px;">
                            </td>
                            <td>{{ $product->name }}</td>
                            <td>${{ number_format($product->price, 2) }}</td>
                            <td>
                                {{-- استخدام العلاقة (Relationship) لعرض اسم القسم الفرعي --}}
                                <span class="badge bg-secondary">
                                    {{ $product->subcategory->name ?? 'غير محدد' }}
                                </span>
                            </td>
                            <td>
                                {{-- زر التعديل --}}
                                <a href="{{ route('products.edit', $product->id) }}" class="btn btn-sm btn-primary">
                                    <i class="fas fa-edit"></i>
                                </a>

                                {{-- زر الحذف --}}
                                <form action="{{ route('products.destroy', $product->id) }}" method="POST" style="display:inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('هل أنت متأكد من حذف هذا المنتج؟')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">لا توجد منتجات حالياً. ابدأ بإضافة منتج جديد!</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            {{-- ترقيم الصفحات (Pagination) --}}
            <div class="d-flex justify-content-center mt-3">
                {{ $products->links('pagination::bootstrap-4') }}
            </div>
        </div>
    </div>
</div>
@endsection
