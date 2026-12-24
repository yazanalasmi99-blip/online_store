@extends('layouts.app')

@section('content')
<div class="container" style="margin-top: 150px; margin-bottom: 150px;">
    <div class="row">
        <div class="col-lg-12">
            <div class="section-title text-center">
                <h3>إدارة <span class="orange-text">الأقسام الرئيسية</span></h3>
            </div>
        </div>
    </div>

    {{-- منطقة لعرض رسائل النجاح بعد الإضافة أو التعديل --}}
    @if(session('success'))
        <div class="alert alert-success mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="row mb-4">
        <div class="col-md-12 text-left">
            {{-- زر إضافة قسم جديد (سيعمل لأن دالة create لديك جاهزة) --}}
            <a href="{{ route('categories.create') }}" class="btn btn-success">
                <i class="fas fa-plus"></i> إضافة قسم رئيسي جديد
            </a>
            <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary ms-2">العودة للوحة التحكم</a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <table class="table table-bordered table-hover shadow-sm">
                <thead class="thead-dark">
                    <tr>
                        <th>#</th>
                        <th>اسم القسم</th>
                        <th>الأيقونة</th>
                        <th>العمليات</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($categories as $category)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $category->name }}</td>
                            <td><i class="fas {{ $category->icon }} fa-2x orange-text"></i></td>
                            <td>
                                {{-- زر إضافة قسم فرعي تابع لهذا القسم --}}
                                <a href="{{ route('subcategories.create', ['category_id' => $category->id]) }}" class="btn btn-info btn-sm text-white" title="إضافة قسم فرعي لهذا القسم">
                                    <i class="fas fa-plus-circle"></i> قسم فرعي
                                </a>

                                {{-- زر التعديل --}}
                                <a href="{{ route('categories.edit', $category->id) }}" class="btn btn-primary btn-sm">
                                    <i class="fas fa-edit"></i> تعديل
                                </a>

                                {{-- زر الحذف --}}
                                <form action="{{ route('categories.destroy', $category->id) }}" method="POST" style="display: inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('هل أنت متأكد؟ سيتم حذف كل المنتجات التابعة لهذا القسم!')">
                                        <i class="fas fa-trash"></i> حذف
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
