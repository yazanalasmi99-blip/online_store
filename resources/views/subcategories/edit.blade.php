@extends('layouts.app')

@section('content')
<div class="container" style="margin-top: 150px; margin-bottom: 150px;">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">تعديل القسم الفرعي: {{ $subcategory->name }}</h4>
                </div>
                <div class="card-body p-4">

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('subcategories.update', $subcategory->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label font-weight-bold">القسم الرئيسي (الأب)</label>
                            <select name="category_id" class="form-control form-select" required>
                                @foreach($categories as $cat)
                                    {{-- التحقق لتحديد الخيار الحالي تلقائياً --}}
                                    <option value="{{ $cat->id }}" {{ $subcategory->category_id == $cat->id ? 'selected' : '' }}>
                                        {{ $cat->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="form-label font-weight-bold">اسم القسم الفرعي</label>
                            <input type="text" name="name" class="form-control" value="{{ old('name', $subcategory->name) }}" required>
                        </div>

                        <div class="text-center">
                            <button type="submit" class="btn btn-primary px-5">تحديث البيانات</button>
                            <a href="{{ route('subcategories.index') }}" class="btn btn-secondary ms-2">إلغاء</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
