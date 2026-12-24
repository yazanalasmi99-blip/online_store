@extends('layouts.app')

@section('content')
<div class="container" style="margin-top: 150px; margin-bottom: 150px;">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">تعديل المنتج: {{ $product->name }}</h4>
                </div>
                <div class="card-body p-5">

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- enctype ضروري جداً لأننا قد نرفع صورة جديدة --}}
                    <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label font-weight-bold">اسم المنتج</label>
                                <input type="text" name="name" class="form-control" required value="{{ old('name', $product->name) }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label font-weight-bold">السعر ($)</label>
                                <input type="number" step="0.01" name="price" class="form-control" required value="{{ old('price', $product->price) }}">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label font-weight-bold">القسم الفرعي</label>
                            <select name="subcategory_id" class="form-control form-select" required>
                                @foreach($subcategories as $sub)
                                    <option value="{{ $sub->id }}" {{ $product->subcategory_id == $sub->id ? 'selected' : '' }}>
                                        {{ $sub->category->name }} -> {{ $sub->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label font-weight-bold">الوصف</label>
                            <textarea name="description" class="form-control" rows="4" required>{{ old('description', $product->description) }}</textarea>
                        </div>

                        <div class="mb-4">
                            <label class="form-label font-weight-bold">صورة المنتج</label>
                            <input type="file" name="image" class="form-control" accept="image/*">
                            <div class="mt-3 p-2 border rounded bg-light">
                                <p class="mb-1 text-muted small">الصورة الحالية:</p>
                                {{-- استخدام Accessor لعرض الصورة الحالية --}}
                                <img src="{{ $product->image_url }}" alt="Current Image" style="height: 100px; border-radius: 5px;">
                            </div>
                        </div>

                        <div class="text-center mt-4">
                            <button type="submit" class="btn btn-primary px-5">تحديث البيانات</button>
                            <a href="{{ route('products.index') }}" class="btn btn-secondary ms-2">إلغاء</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
