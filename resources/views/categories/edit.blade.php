@extends('layouts.app')

@section('content')
<div class="container" style="margin-top: 150px; margin-bottom: 150px;">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0"><i class="fas fa-edit"></i> تعديل القسم: {{ $category->name }}</h4>
                </div>
                <div class="card-body">
                    {{-- عرض أخطاء التحقق (Validation Errors) --}}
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
                       Form Action: يوجه إلى دالة update في CategoryController
                       Method: POST (لأن المتصفح لا يدعم PUT مباشرة)
                    --}}
                    <form action="{{ route('categories.update', $category->id) }}" method="POST">
                        @csrf
                        {{-- Method Spoofing: نخبر لارفيل أن هذا الطلب هو PUT --}}
                        @method('PUT')

                        <div class="form-group mb-3">
                            <label for="name" class="font-weight-bold">اسم القسم</label>
                            {{-- old('name', $category->name): يعرض القيمة القديمة عند الخطأ، أو القيمة من قاعدة البيانات --}}
                            <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $category->name) }}" required>
                        </div>

                        <div class="form-group mb-4">
                            <label for="icon" class="font-weight-bold">أيقونة (FontAwesome)</label>
                            <input type="text" name="icon" id="icon" class="form-control" value="{{ old('icon', $category->icon) }}" required>
                            <small class="text-muted">مثال: fa-car, fa-user</small>
                        </div>

                        <div class="text-center">
                            <button type="submit" class="btn btn-primary px-5">
                                <i class="fas fa-save"></i> حفظ التعديلات
                            </button>
                            <a href="{{ route('categories.index') }}" class="btn btn-secondary px-3 ms-2">
                                إلغاء
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
