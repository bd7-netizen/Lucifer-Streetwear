<!doctype html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="LUCIFER Streetwear - متجر ستريت وير بلمسة حضرية.">
    <title>@yield('title', 'LUCIFER | ستريت وير')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <div class="site-noise"></div>

    <nav class="navbar navbar-expand-lg site-nav">
        <div class="container py-2">
            <a class="navbar-brand brand-mark" href="{{ route('home') }}">
                <span class="brand-dot"></span>
                LUCIFER<span class="brand-sub">/99</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="فتح القائمة">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav mx-auto gap-lg-2">
                    <li class="nav-item"><a @class(['nav-link', 'active' => request()->routeIs('home')]) href="{{ route('home') }}">الرئيسية</a></li>
                    <li class="nav-item"><a @class(['nav-link', 'active' => request()->routeIs('products.*')]) href="{{ route('products.index') }}">المجموعة</a></li>
                    <li class="nav-item"><a @class(['nav-link', 'active' => request()->routeIs('lookbook')]) href="{{ route('lookbook') }}">لوك بوك</a></li>
                    <li class="nav-item"><a @class(['nav-link', 'active' => request()->routeIs('about')]) href="{{ route('about') }}">عنّا</a></li>
                    <li class="nav-item"><a @class(['nav-link', 'active' => request()->routeIs('contact')]) href="{{ route('contact') }}">تواصل</a></li>
                </ul>
                <a class="nav-cta" href="{{ route('products.index') }}">تسوّق الآن <span>↗</span></a>
            </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
            <div class="footer-brand">LUCIFER<span>/99</span></div>
            <p class="mb-0">صُمّم للذين يصنعون حضورهم بأنفسهم.</p>
            <small>© {{ date('Y') }} جميع الحقوق محفوظة</small>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
