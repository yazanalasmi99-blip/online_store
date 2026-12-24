@extends('layouts.app')

@section('content')
<div class="breadcrumb-section breadcrumb-bg">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 offset-lg-2 text-center">
                <div class="breadcrumb-text">
                    <p>مشروع جامعي أكاديمي</p>
                    <h1>من نحن</h1>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="mt-150 mb-150">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="featured-text text-center">
                    <h2 class="pb-3">عن <span class="orange-text">المشروع</span></h2>
                    <div class="row justify-content-center">
                        <div class="col-lg-10 mb-4">

                            <div class="lead" style="line-height: 2; font-size: 18px; color: #555;">
                                <p>من إعداد الطالب:</p>
                                <h3 style="color: #F28123; margin-bottom: 20px;">يزن العاسمي</h3>

                                <p>
                                    يمثل هذا المشروع تطبيقاً عملياً لما تعلمناه في مساق
                                    <strong style="color: #051922;">"تطوير البرمجيات وتوثيقها"</strong>،
                                    وذلك تحت إشراف وتوجيه:
                                </p>

                                {{-- تنسيق مميز لاسم الدكتور --}}
                                <div style="margin-top: 15px;">
                                    <span style="display: inline-block; background-color: #051922; color: #fff; padding: 10px 25px; border-radius: 50px; font-size: 1.2em; box-shadow: 0 5px 15px rgba(0,0,0,0.15); transition: transform 0.3s;" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
                                        <i class="fas fa-chalkboard-teacher" style="color: #F28123; margin-left: 10px;"></i>
                                        الدكتور أحمد مهيرات
                                    </span>
                                </div>

                            </div>
                        </div>

                        <div class="col-lg-6 col-md-6 mb-4 mb-md-5">
                            <div class="list-box d-flex justify-content-center text-start">
                                <div class="list-icon">
                                    <i class="fas fa-university"></i>
                                </div>
                                <div class="content ps-3">
                                    <h3>مشروع أكاديمي</h3>
                                    <p>توثيق وتطوير برمجيات وفق المعايير الأكاديمية.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6 mb-5 mb-md-5">
                            <div class="list-box d-flex justify-content-center text-start">
                                <div class="list-icon">
                                    <i class="fas fa-code"></i>
                                </div>
                                <div class="content ps-3">
                                    <h3>تقنيات حديثة</h3>
                                    <p>مبني باستخدام Laravel, MySQL, Bootstrap.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
