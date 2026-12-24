@extends('layouts.app')

@section('content')
<div class="breadcrumb-section breadcrumb-bg">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 offset-lg-2 text-center">
                <div class="breadcrumb-text">
                    <p>دعم 24/7</p>
                    <h1>تواصل معنا</h1>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="contact-from-section mt-150 mb-150">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mb-5 mb-lg-0">
                <div class="form-title">
                    <h2>هل لديك أي استفسار؟</h2>
                    <p>فريق الدعم جاهز للرد على استفساراتك في أي وقت.</p>
                </div>
                <div id="form_status"></div>
                <div class="contact-form">
                    <form>
                        <p>
                            <input type="text" placeholder="الاسم" name="name" id="name">
                            <input type="email" placeholder="البريد الإلكتروني" name="email" id="email">
                        </p>
                        <p>
                            <input type="tel" placeholder="الهاتف" name="phone" id="phone">
                            <input type="text" placeholder="الموضوع" name="subject" id="subject">
                        </p>
                        <p><textarea name="message" id="message" cols="30" rows="10" placeholder="الرسالة"></textarea></p>
                        <p><button type="button" class="boxed-btn">إرسال الرسالة</button></p>
                    </form>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="contact-form-wrap">
                    <div class="contact-form-box">
                        <h4><i class="fas fa-map"></i> عنوان المتجر</h4>
                        <p>شارع التحلية <br> الرياض, المملكة العربية السعودية</p>
                    </div>
                    <div class="contact-form-box">
                        <h4><i class="far fa-clock"></i> ساعات العمل</h4>
                        <p>الأحد - الخميس: 8 صباحاً - 9 مساءً <br> الجمعة: 2 ظهراً - 10 مساءً</p>
                    </div>
                    <div class="contact-form-box">
                        <h4><i class="fas fa-address-book"></i> اتصل بنا</h4>
                        <p>هاتف: +966 50 000 0000 <br> البريد: support@online_store.com</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
