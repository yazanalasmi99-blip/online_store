@extends('layouts.app')

@section('content')
<div class="container" style="margin-top: 150px; margin-bottom: 150px;">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow">
                <div class="card-header bg-orange text-white">
                    <h4 class="mb-0" style="color: #F28123;">إضافة منتج جديد</h4>
                </div>
                <div class="card-body p-5">
                    {{-- عرض الأخطاء إن وجدت --}}
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{--
                        ملاحظة مهمة: enctype="multipart/form-data" ضروري جداً عند رفع الملفات والصور
                        بدونه لن يتم إرسال الصورة للسيرفر
                    --}}
                    <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label font-weight-bold">اسم المنتج</label>
                                <input type="text" name="name" class="form-control" required value="{{ old('name') }}" placeholder="اسم المنتج">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label font-weight-bold">السعر ($)</label>
                                <input type="number" step="0.01" name="price" class="form-control" required value="{{ old('price') }}" placeholder="0.00">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label font-weight-bold">القسم الفرعي</label>
                            <select name="subcategory_id" class="form-control form-select" required>
                                <option value="">اختر القسم التابع له...</option>
                                @foreach($subcategories as $sub)
                                    {{-- التحديد التلقائي بناءً على الرابط أو القيمة السابقة --}}
                                    <option value="{{ $sub->id }}" {{ (old('subcategory_id') == $sub->id || request('subcategory_id') == $sub->id) ? 'selected' : '' }}>
                                        {{ $sub->category->name }} -> {{ $sub->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label font-weight-bold">وصف المنتج</label>
                            <textarea name="description" class="form-control" rows="4" required placeholder="اكتب وصفاً جذاباً للمنتج...">{{ old('description') }}</textarea>
                        </div>

                        <div class="mb-4">
                            <label class="form-label font-weight-bold">صورة المنتج</label>
                            <input type="file" name="image" class="form-control" required accept="image/*">
                            <small class="text-muted">يقبل: jpg, jpeg, png, gif (الحد الأقصى 2MB)</small>
                        </div>

                        <div class="text-center mt-4">
                            <button type="submit" class="boxed-btn">حفظ المنتج</button>
                            <a href="{{ route('products.index') }}" class="btn btn-secondary ms-2" style="border-radius: 50px; padding: 10px 20px;">إلغاء</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
