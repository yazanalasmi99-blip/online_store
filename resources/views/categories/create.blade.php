@extends('layouts.app') {{-- لكي يظهر الهيدر والفوتر --}}

@section('content')
<div class="container mt-5" style="padding-top: 150px; padding-bottom: 100px;">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-orange text-white text-center">
                    <h3 class="mb-0" style="color: #F28123;">إضافة قسم جديد للمتجر</h3>
                </div>
                <div class="card-body p-5">
                    <form action="{{ route('categories.store') }}" method="POST">
                        @csrf {{-- سطر الحماية الإلزامي --}}

                        <div class="mb-4">
                            <label class="form-label font-weight-bold">اسم القسم الرئيسي:</label>
                            <input type="text" name="name" class="form-control" placeholder="مثلاً: أدوات منزلية، ألعاب.." required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label font-weight-bold">أيقونة القسم (FontAwesome):</label>
                            <input type="text" name="icon" class="form-control" placeholder="مثلاً: fa-tv, fa-mobile, fa-home" required>
                            <small class="text-muted">يمكنك استخدام أكواد FontAwesome لتمييز القسم بصرياً.</small>
                        </div>

                        <div class="text-center">
                            <button type="submit" class="boxed-btn" style="width: 200px;">حفظ القسم</button>
                            <a href="/" class="btn btn-secondary ms-2" style="border-radius: 50px; padding: 10px 30px;">إلغاء</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
