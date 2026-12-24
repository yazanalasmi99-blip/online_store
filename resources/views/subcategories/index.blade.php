@extends('layouts.app')

@section('content')
<div class="container mt-150 mb-150">
    <div class="row mb-4">
        <div class="col-md-6">
            <h2>إدارة <span class="orange-text">الأقسام الفرعية</span></h2>
        </div>
        <div class="col-md-6 text-left">
            <a href="{{ route('subcategories.create') }}" class="boxed-btn">
                <i class="fas fa-plus"></i> إضافة قسم فرعي
            </a>
            <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary ms-2">لوحة التحكم</a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-hover table-bordered">
                <thead class="thead-dark">
                    <tr>
                        <th>#</th>
                        <th>اسم القسم الفرعي</th>
                        <th>يتبع للقسم الرئيسي</th>
                        <th>عدد المنتجات</th>
                        <th>العمليات</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($subcategories as $sub)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $sub->name }}</td>
                            <td>
                                <span class="badge bg-secondary">
                                    <i class="fas {{ $sub->category->icon ?? 'fa-box' }}"></i> {{ $sub->category->name }}
                                </span>
                            </td>
                            <td>{{ $sub->products->count() }}</td>
                            <td>
                                {{-- زر إضافة منتج لهذا القسم الفرعي --}}
                                <a href="{{ route('products.create', ['subcategory_id' => $sub->id]) }}" class="btn btn-success btn-sm" title="إضافة منتج لهذا القسم">
                                    <i class="fas fa-plus"></i> منتج
                                </a>

                                <a href="{{ route('subcategories.edit', $sub->id) }}" class="btn btn-sm btn-primary">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('subcategories.destroy', $sub->id) }}" method="POST" style="display:inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('هل أنت متأكد؟')">
                                        <i class="fas fa-trash"></i>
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
