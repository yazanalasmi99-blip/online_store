@extends('layouts.app')

@section('content')
<div class="container" style="margin-top: 150px; margin-bottom: 150px;">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card shadow">
                <div class="card-header bg-orange text-white">
                    <h4 class="mb-0" style="color: #F28123;">إضافة قسم فرعي جديد</h4>
                </div>
                <div class="card-body p-4">
                    {{-- عرض أخطاء التحقق --}}
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('subcategories.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label font-weight-bold">القسم الرئيسي</label>
                            <select name="category_id" class="form-control form-select" required>
                                <option value="">اختر القسم الرئيسي...</option>
                                @foreach($categories as $cat)
                                    {{--
                                        Logic: نتحقق مما إذا كان الرابط يحتوي على category_id
                                        إذا كان موجوداً، نجعل هذا الخيار محدداً تلقائياً (Selected)
                                    --}}
                                    <option value="{{ $cat->id }}" {{ (request('category_id') == $cat->id || old('category_id') == $cat->id) ? 'selected' : '' }}>
                                        {{ $cat->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="form-label font-weight-bold">اسم القسم الفرعي</label>
                            <input type="text" name="name" class="form-control" placeholder="مثلاً: هواتف ذكية، ملابس شتوية..." value="{{ old('name') }}" required>
                        </div>

                        <div class="text-center">
                            <button type="submit" class="boxed-btn">حفظ البيانات</button>
                            <a href="{{ route('subcategories.index') }}" class="btn btn-secondary ms-2" style="border-radius: 50px; padding: 10px 20px;">إلغاء</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
