<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="description" content="Responsive Bootstrap4 Shop Template, Created by Imran Hossain from https://imransdesign.com/">

	<title>أون لاين ستور</title>

	<link rel="shortcut icon" type="image/png" href="{{ asset('assets/img/favicon.png') }}">
	<link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,700" rel="stylesheet">
	<link href="https://fonts.googleapis.com/css?family=Poppins:400,700&display=swap" rel="stylesheet">
    {{-- Google Fonts: Cairo for Arabic --}}
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700;900&display=swap" rel="stylesheet">

	<link rel="stylesheet" href="{{ asset('assets/css/all.min.css') }}">
	<link rel="stylesheet" href="{{ asset('assets/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.rtl.min.css" integrity="sha384-gXt9imSW0VcJVHezoNQsP+TNrjYXoGcrqBZJpry9zJt8PCQjobwmhMGaDHTASo9N" crossorigin="anonymous">
	<link rel="stylesheet" href="{{ asset('assets/css/owl.carousel.css') }}">
	<link rel="stylesheet" href="{{ asset('assets/css/magnific-popup.css') }}">
	<link rel="stylesheet" href="{{ asset('assets/css/animate.css') }}">
	<link rel="stylesheet" href="{{ asset('assets/css/meanmenu.min.css') }}">
	<link rel="stylesheet" href="{{ asset('assets/css/main.css') }}">
	<link rel="stylesheet" href="{{ asset('assets/css/responsive.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/rtl.css') }}">

    {{-- SweetAlert2 CSS --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    <style>
        /* --- 1. General & Typography --- */
        body {
            padding-top: 0 !important;
            font-family: 'Cairo', sans-serif !important; /* تغيير الخط لخط عربي جميل */
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: 'Cairo', sans-serif !important;
        }

        /* --- LOGO STYLES --- */
        .logo-text {
            font-family: 'Cairo', sans-serif;
            font-weight: 900;
            font-size: 24px;
            color: #fff;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
            letter-spacing: -0.5px;
        }
        .logo-text span { color: #F28123; }
        .logo-text i { font-size: 28px; color: #F28123; }

        .amz-logo:hover, .logo-text:hover {
            color: #fff;
            transform: scale(1.02);
            transition: transform 0.2s;
        }

        /* --- 2. Custom Scrollbar --- */
        ::-webkit-scrollbar {
            width: 10px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        ::-webkit-scrollbar-thumb {
            background: #F28123;
            border-radius: 5px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #d16b15;
        }

        /* --- 3. Amazon Style Header CSS --- */
        .amazon-top-header {
            background-color: #131921;
            color: #fff;
            padding: 10px 0;
            position: sticky;
            top: 0;
            z-index: 1001;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .header-flex {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            padding: 0 20px;
        }

        /* Search Bar Enhancements */
        .amz-search-container {
            flex-grow: 1;
            max-width: 800px;
        }

        .amz-search-form {
            display: flex;
            border-radius: 4px;
            overflow: hidden;
            background: #fff;
            box-shadow: 0 0 5px rgba(255, 255, 255, 0.2);
        }

        .amz-search-select {
            background: #f3f3f3;
            border: none;
            border-left: 1px solid #cdcdcd;
            font-size: 13px;
            color: #555;
            padding: 0 15px;
            cursor: pointer;
            outline: none;
        }

        .amz-search-input {
            width: 100%;
            border: none;
            padding: 10px 15px;
            outline: none;
            font-size: 14px;
        }

        .amz-search-btn {
            background: linear-gradient(to bottom, #febd69, #f3a847);
            border: none;
            padding: 0 25px;
            cursor: pointer;
            transition: 0.3s;
        }

        .amz-search-btn:hover {
            background: linear-gradient(to bottom, #f3a847, #febd69);
        }

        /* Nav Right Items */
        .amz-nav-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .amz-nav-item {
            color: #fff;
            text-decoration: none;
            display: flex;
            flex-direction: column;
            line-height: 1.2;
            font-size: 14px;
            transition: transform 0.2s;
        }

        .amz-nav-item:hover {
            color: #fff;
            transform: translateY(-2px);
            text-shadow: 0 0 10px rgba(255,255,255,0.3);
        }

        /* --- 4. Bottom Nav --- */
        .amazon-bottom-nav {
            background-color: #232f3e;
            color: #fff;
            padding: 0 20px;
            height: 45px;
            display: flex;
            align-items: center;
            position: relative;
            z-index: 1000;
            overflow: visible !important;
        }

        .amz-menu-links {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .amz-menu-links li a {
            color: #ccc;
            text-decoration: none;
            font-size: 14px;
            padding: 8px 10px;
            font-weight: 500;
            transition: color 0.3s;
        }

        .amz-menu-links li a:hover, .amz-menu-links li a.active {
            color: #fff;
            text-decoration: underline;
        }

        /* --- 5. Improved Product Cards (Aesthetic) --- */
        .single-product-item {
            transition: all 0.3s ease-in-out;
            border: 1px solid #f0f0f0;
            border-radius: 10px;
            overflow: hidden;
            background: #fff;
        }

        .single-product-item:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.1);
            border-color: #F28123;
        }

        .cart-btn, .boxed-btn {
            background: linear-gradient(45deg, #F28123, #ff9f43);
            border: none;
            color: #fff;
            border-radius: 50px;
            transition: 0.3s;
        }

        .cart-btn:hover, .boxed-btn:hover {
            background: linear-gradient(45deg, #d16b15, #F28123);
            box-shadow: 0 5px 15px rgba(242, 129, 35, 0.4);
            color: #fff;
        }

        /* --- 6. Improved Dropdowns --- */
        .dropdown-menu-custom {
            text-align: right;
            max-height: 400px;
            overflow-y: auto;
            min-width: 260px;
            background-color: #ffffff !important;
            border-radius: 8px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
            padding: 8px 0;
            margin-top: 10px;
            z-index: 99999 !important;
            border: none;
            color: #333 !important;
            animation: fadeIn 0.2s ease-in-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .dropdown-menu-custom .dropdown-item {
            color: #333 !important;
            padding: 10px 20px;
            border-bottom: 1px solid #f9f9f9;
            font-size: 14px;
            transition: all 0.2s;
        }

        .dropdown-menu-custom .dropdown-item:hover {
            background-color: #fff8f0 !important;
            color: #F28123 !important;
            padding-right: 25px; /* movement effect */
        }

        .dropdown-header {
            color: #F28123 !important;
            font-weight: bold;
            text-transform: uppercase;
            padding: 10px 20px;
            font-size: 12px;
            letter-spacing: 1px;
            background-color: #fafafa;
        }

        /* --- 7. Table Improvements --- */
        table {
            background: #fff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        table tbody tr {
            transition: background-color 0.2s;
        }

        table tbody tr:hover {
            background-color: #fcfcfc;
        }

        /* Mobile */
        @media (max-width: 991px) {
            .amz-search-container { display: none; }
            .mobile-search-bar { display: block; padding: 10px; background: #232f3e; }
            .amazon-bottom-nav { overflow-x: auto; white-space: nowrap; }
        }
        @media (min-width: 992px) {
            .mobile-search-bar { display: none; }
        }

    </style>
</head>
<body>

    @php
        $totalQuantity = 0;
        if(session('cart')) {
            foreach(session('cart') as $id => $details) {
                $totalQuantity += $details['quantity'];
            }
        }
    @endphp

    {{-- رسالة نجاح عائمة تظهر عند إضافة منتج --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show custom-alert" role="alert">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

	<div class="top-header-area" id="sticker">
		<div class="container">
			<div class="row">
				<div class="col-lg-12 col-sm-12 text-center">
					<div class="main-menu-wrap">

                        {{-- ================= LOGO AREA (Second Header) ================= --}}
						<div class="site-logo">
							<a href="{{ route('home') }}" class="logo-text" style="color: #F28123; text-decoration: none;">
								<i class="fas fa-shopping-basket"></i>
                                <span style="color: #051922;">أون لاين</span> <span style="color: #F28123;">ستور</span>
							</a>
						</div>
                        {{-- ============================================================ --}}

						<nav class="main-menu">
							<ul>


<li>
    <div class="header-icons">
        <a class="shopping-cart" href="{{ route('cart.index') }}">
            <i class="fas fa-shopping-cart"></i>
            {{-- عرض العداد المحسوب الجديد في الهيدر --}}
            @if($totalQuantity > 0)
                <span class="badge bg-danger" style="position: relative; top: -10px; right: 5px; border-radius: 50%;">
                    {{ $totalQuantity }}
                </span>
            @endif
        </a>
    </div>
</li>
                                <li class="{{ request()->routeIs('home') ? 'current-list-item' : '' }}">
                                    <a href="{{ route('home') }}">الرئيسية</a>
                                </li>

                                {{--
                                    تحديث: تحويل رابط الأقسام إلى قائمة منسدلة
                                    يتم جلب البيانات ($shareCategories) من AppServiceProvider
                                --}}
								<li class="{{ request()->routeIs('shop') ? 'current-list-item' : '' }}">
                                    <a href="{{ route('shop') }}">الأقسام</a>
                                    <ul class="sub-menu">
                                        {{-- الخيار الأول: كل الأقسام --}}
                                        <li><a href="{{ route('shop') }}">كل المنتجات</a></li>

                                        {{-- تكرار الأقسام الموجودة في قاعدة البيانات --}}
                                        @if(isset($shareCategories))
                                            @foreach($shareCategories as $cat)
                                                <li>
                                                    {{-- رابط للفلترة حسب رقم القسم --}}
                                                    <a href="{{ route('shop', ['category' => $cat->id]) }}">
                                                        {{ $cat->name }}
                                                    </a>
                                                </li>
                                            @endforeach
                                        @endif
                                    </ul>
                                </li>

                                <li><a href="{{ route('about') }}">من نحن</a></li>
                                <li><a href="{{ route('contact') }}">تواصل معنا</a></li>

                                @auth
                                    {{--
                                        تعديل هام:
                                        إظهار قائمة "إدارة المتجر" فقط إذا كان نوع المستخدم "admin"
                                    --}}
                                    @if(Auth::user()->usertype === 'admin')
                                        <li>
                                            <a href="#">إدارة المتجر</a>
                                            <ul class="sub-menu">
                                                <li><a href="{{ route('dashboard') }}">لوحة الإحصائيات</a></li>
                                                <li><a href="{{ route('categories.index') }}">الأقسام الرئيسية</a></li>
                                                <li><a href="{{ route('subcategories.index') }}">الأقسام الفرعية</a></li>
                                                <li><a href="{{ route('products.index') }}">المنتجات</a></li>
                                            </ul>
                                        </li>
                                    @endif

                                    <li>
                                        <a href="#" style="color: #F28123;">
                                            <i class="fas fa-user-circle"></i> {{ Auth::user()->name }}
                                        </a>
                                        <ul class="sub-menu">
                                            <li><a href="{{ route('profile.edit') }}">الملف الشخصي</a></li>
                                            <li><a href="{{ route('my.orders') }}">طلباتي السابقة</a></li>
                                            <li>
                                                <form method="POST" action="{{ route('logout') }}">
                                                    @csrf
                                                    <a href="{{ route('logout') }}" onclick="event.preventDefault(); this.closest('form').submit();">
                                                        تسجيل الخروج
                                                    </a>
                                                </form>
                                            </li>
                                        </ul>
                                    </li>
                                @else
                                    {{-- القائمة الخاصة بالزائر --}}
                                    <li>
                                        <div class="header-icons">
                                            <a class="mobile-hide search-bar-icon" href="{{ route('login') }}" style="font-size: 14px; margin-left: 10px;"><i class="fas fa-sign-in-alt"></i> دخول</a>
                                            <a class="mobile-hide search-bar-icon" href="{{ route('register') }}" style="font-size: 14px; background-color: #F28123; color: white !important; padding: 5px 15px; border-radius: 20px;"><i class="fas fa-user-plus"></i> حساب جديد</a>
                                        </div>
                                    </li>
                                @endauth
							</ul>
						</nav>
						<a class="mobile-show search-bar-icon" href="#"><i class="fas fa-search"></i></a>
						<div class="mobile-menu"></div>
						</div>
				</div>
			</div>
		</div>
	</div>

    <!-- ==========================================
         1. TOP HEADER (Amazon Style)
    ========================================== -->
    <div class="amazon-top-header">
        <div class="header-flex">

            <!-- Logo (Code Based) -->
            <a href="{{ route('home') }}" class="logo-text">
                <i class="fas fa-shopping-basket"></i>
                أون لاين <span>ستور</span>
            </a>

            <!-- Search Bar -->
            <div class="amz-search-container">
                <form action="{{ route('shop') }}" method="GET" class="amz-search-form">
                    <select class="amz-search-select" name="category">
                        <option value="">جميع الأقسام</option>
                        @if(isset($shareCategories))
                            @foreach($shareCategories as $cat)
                                <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        @endif
                    </select>
                    <input type="text" name="search" class="amz-search-input" placeholder="ابحث عن المنتجات..." value="{{ request('search') }}">
                    <button type="submit" class="amz-search-btn">
                        <i class="fas fa-search" style="font-size: 20px; color: #333;"></i>
                    </button>
                </form>
            </div>

            <!-- Right Icons -->
            <div class="amz-nav-right">

                <!-- Account Dropdown -->
                <div class="dropdown">
                    <a href="#" class="amz-nav-item dropdown-toggle" id="accountDropdown" data-bs-toggle="dropdown" style="display: flex; align-items: center; flex-direction: row; gap: 8px;">
                        <i class="fas fa-user-circle" style="font-size: 32px;"></i>
                        <div style="display: flex; flex-direction: column;">
                            <small>مرحباً،</small>
                            <strong>{{ Auth::check() ? Auth::user()->name : 'سجل الدخول' }}</strong>
                        </div>
                    </a>

                    <ul class="dropdown-menu dropdown-menu-custom" aria-labelledby="accountDropdown">
                        @auth
                            @if(Auth::user()->usertype === 'admin')
                                <li><h6 class="dropdown-header">لوحة الإدارة</h6></li>
                                <li><a class="dropdown-item" href="{{ route('dashboard') }}"><i class="fas fa-tachometer-alt ml-2"></i> لوحة التحكم</a></li>
                                <li><hr class="dropdown-divider"></li>
                            @endif
                            <li><h6 class="dropdown-header">حسابي</h6></li>
                            <li><a class="dropdown-item" href="{{ route('my.orders') }}"><i class="fas fa-box ml-2"></i> طلباتي</a></li>
                            <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="fas fa-user-cog ml-2"></i> إعدادات الحساب</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger"><i class="fas fa-sign-out-alt ml-2"></i> تسجيل الخروج</button>
                                </form>
                            </li>
                        @else
                            <li>
                                <a class="dropdown-item login-dropdown-item" href="{{ route('login') }}">
                                    <span class="login-dropdown-title">تسجيل الدخول</span>
                                    <span class="login-dropdown-subtitle">هل لديك حساب؟</span>
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item login-dropdown-item" href="{{ route('register') }}">
                                    <span class="login-dropdown-title">تسجيل حساب جديد</span>
                                    <span class="login-dropdown-subtitle">ليس لديك حساب؟</span>
                                </a>
                            </li>
                        @endauth
                    </ul>
                </div>

                <!-- Orders -->
                <a href="{{ route('my.orders') }}" class="amz-nav-item">
                    <small>مشترياتك</small>
                    <strong>الطلبات</strong>
                </a>

                <!-- Cart -->
                <a href="{{ route('cart.index') }}" class="amz-nav-item amz-cart-icon">
                    <div style="position: relative;">
                        <i class="fas fa-shopping-cart" style="font-size: 30px;"></i>
                        <span style="position: absolute; top: -10px; right: 8px; color: #f08804; font-weight: bold;">{{ $totalQuantity }}</span>
                    </div>
                    <strong style="margin-right: 5px; align-self: center;">السلة</strong>
                </a>
            </div>
        </div>
    </div>

    <!-- Mobile Search -->
    <div class="mobile-search-bar">
        <form action="{{ route('shop') }}" method="GET" class="d-flex">
            <input type="text" name="search" class="form-control" placeholder="بحث..." style="border-radius: 0;">
            <button class="btn btn-warning" style="border-radius: 0;"><i class="fas fa-search"></i></button>
        </form>
    </div>

    <!-- ==========================================
         2. BOTTOM NAVIGATION
    ========================================== -->
    <div class="amazon-bottom-nav">
        <ul class="amz-menu-links">

            <li>
                <div class="dropdown">
                    <a href="#" class="amz-all-menu dropdown-toggle" data-bs-toggle="dropdown">
                        <i class="fas fa-bars"></i> الكل
                    </a>
                    <ul class="dropdown-menu dropdown-menu-custom">
                        <li><span class="dropdown-header">تسوق حسب القسم</span></li>

                        <li>
                            <a class="dropdown-item" href="{{ route('shop') }}">
                                <strong><i class="fas fa-th ml-2"></i> عرض جميع المنتجات</strong>
                            </a>
                        </li>
                        <li><hr class="dropdown-divider"></li>

                        @if(isset($shareCategories) && count($shareCategories) > 0)
                            @foreach($shareCategories as $cat)
                                <li>
                                    <a class="dropdown-item d-flex justify-content-between align-items-center" href="{{ route('shop', ['category' => $cat->id]) }}">
                                        <span><i class="fas {{ $cat->icon ?? 'fa-box' }} text-muted ml-2"></i> {{ $cat->name }}</span>
                                    </a>
                                </li>
                            @endforeach
                        @else
                            <li><span class="dropdown-item text-muted">لا توجد أقسام حالياً.</span></li>
                        @endif
                    </ul>
                </div>
            </li>

            <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">الرئيسية</a></li>
            <li><a href="{{ route('shop') }}" class="{{ request()->routeIs('shop') ? 'active' : '' }}">الأقسام</a></li>
            <li><a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">من نحن</a></li>
            <li><a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}">تواصل معنا</a></li>

            @auth
                @if(Auth::user()->usertype === 'admin')
                    <li><a href="{{ route('dashboard') }}" style="color: #febd69;">إدارة المتجر</a></li>
                @endif
            @endauth

        </ul>
    </div>

    <!-- Main Content -->
	@yield('content')

    <!-- Footer Area -->
    <div class="footer-area">
		<div class="container">
			<div class="row">
				<div class="col-lg-3 col-md-6">
					<div class="footer-box about-widget">
						<h2 class="widget-title"> عن أون لاين ستور</h2>
						<p> يمثل هذا المشروع تطبيقاً عملياً لما تعلمناه في مساق "تطوير البرمجيات وتوثيقها"، وذلك تحت إشراف وتوجيه الدكتور أحمد مهيرات.
					</div>
				</div>
				<div class="col-lg-3 col-md-6">
					<div class="footer-box get-in-touch">
						<h2 class="widget-title">تواصل معنا</h2>
						<ul>
</li> اربد , جامعة جدارا </li>
                            <li>support@online_store.com</li>
						</ul>
					</div>
				</div>
				<div class="col-lg-3 col-md-6">
					<div class="footer-box pages">
						<h2 class="widget-title">صفحات</h2>
						<ul>
							<li><a href="{{ route('home') }}">الرئيسية</a></li>
							<li><a href="{{ route('about') }}">من نحن</a></li>
							<li><a href="{{ route('contact') }}">تواصل معنا</a></li>
						</ul>
					</div>
				</div>
				<div class="col-lg-3 col-md-6">
                    <div class="footer-box subscribe">
                        <h2 class="widget-title">النشرة البريدية</h2>
                        <form action="index.html">
                            <input type="email" placeholder="بريدك الإلكتروني">
                            <button type="submit"><i class="fas fa-paper-plane"></i></button>
                        </form>
                    </div>
				</div>
			</div>
		</div>
	</div>
	<div class="copyright">
		<div class="container">
			<div class="row">
				<div class="col-lg-6 col-md-12">
					<p>حقوق النشر &copy; {{ date('Y') }} - <a href="#"أون لاين ستور</a>.</p>
				</div>
                <div class="col-lg-6 text-right col-md-12">
					<div class="social-icons">
						<ul>
							<li><a href="#" target="_blank"><i class="fab fa-facebook-f"></i></a></li>
							<li><a href="#" target="_blank"><i class="fab fa-twitter"></i></a></li>
						</ul>
					</div>
				</div>
			</div>
		</div>
	</div>

    {{-- زر السلة العائم --}}
    <a href="{{ route('cart.index') }}" class="floating-cart-btn" style="position: fixed; bottom: 30px; left: 30px; width: 60px; height: 60px; background-color: #F28123; color: #fff; border-radius: 50%; text-align: center; display: flex; align-items: center; justify-content: center; font-size: 25px; z-index: 9999; box-shadow: 0 5px 15px rgba(242, 129, 35, 0.5); transition: all 0.3s;">
        <i class="fas fa-shopping-cart"></i>
        @if($totalQuantity > 0)
            <span style="position: absolute; top: -5px; right: -5px; width: 25px; height: 25px; background-color: red; color: white; border-radius: 50%; font-size: 14px; font-weight: bold; display: flex; align-items: center; justify-content: center; border: 2px solid white;">{{ $totalQuantity }}</span>
        @endif
    </a>

	<script src="{{ asset('assets/js/jquery-1.11.3.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js"></script>
	<script src="{{ asset('assets/js/jquery.countdown.js') }}"></script>
	<script src="{{ asset('assets/js/jquery.isotope-3.0.6.min.js') }}"></script>
	<script src="{{ asset('assets/js/waypoints.js') }}"></script>
	<script src="{{ asset('assets/js/owl.carousel.min.js') }}"></script>
	<script src="{{ asset('assets/js/jquery.magnific-popup.min.js') }}"></script>
	<script src="{{ asset('assets/js/jquery.meanmenu.min.js') }}"></script>
	<script src="{{ asset('assets/js/sticker.js') }}"></script>
	<script src="{{ asset('assets/js/main.js') }}"></script>

    {{-- مكتبة SweetAlert2 للإشعارات الجميلة --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        // إشعار نجاح (Success Toast)
        @if(session('success'))
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end', // يظهر في أعلى اليمين (أو اليسار حسب الـ RTL)
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer)
                    toast.addEventListener('mouseleave', Swal.resumeTimer)
                }
            });

            Toast.fire({
                icon: 'success',
                title: "{{ session('success') }}"
            });
        @endif

        // إشعار خطأ (Error Toast)
        @if(session('error'))
            Swal.fire({
                icon: 'error',
                title: 'تنبيه...',
                text: "{{ session('error') }}",
                confirmButtonColor: '#F28123'
            });
        @endif
    </script>

</body>
</html>
