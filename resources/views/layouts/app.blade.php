<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'مطعمنا')</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css">
</head>
<body class="d-flex flex-column min-vh-100 bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">مطعمنا</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="menu">
                <div class="navbar-nav">
                    <a href="{{ route('home') }}" @class(['nav-link', 'active' => request()->routeIs('home')])>الرئيسية</a>
                    <a href="{{ route('products.index') }}" @class(['nav-link', 'active' => request()->routeIs('products.*')])>قائمة الطعام</a>
                    <a href="{{ route('about') }}" @class(['nav-link', 'active' => request()->routeIs('about')])>من نحن</a>
                    <a href="{{ route('contact') }}" @class(['nav-link', 'active' => request()->routeIs('contact')])>تواصل معنا</a>
                    <a href="{{ route('hours') }}" @class(['nav-link', 'active' => request()->routeIs('hours')])>أوقات الدوام</a>
                </div>
            </div>
        </div>
    </nav>

    <main class="container py-4">
        @yield('content')
    </main>

    <footer class="bg-dark text-white text-center py-3 mt-auto">
        جميع الحقوق محفوظة &copy; {{ date('Y') }}
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>