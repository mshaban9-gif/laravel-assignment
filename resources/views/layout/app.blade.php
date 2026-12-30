<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'ذَائِقَة المطبخ الشرقي')</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css">
</head>
<body class="bg-white d-flex flex-column min-vh-100">

    <header class="bg-black text-white">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center py-3">
                <a href="{{ route('home') }}" class="text-white text-decoration-none fs-3 fw-bold">
                    ذَائِقَة <span class="fw-light fs-6 text-secondary d-none d-sm-inline">| المطبخ الشرقي</span>
                </a>

                <div class="d-flex align-items-center gap-3">
                    <a href="{{ route('contact') }}" class="text-white text-decoration-none small fw-medium">
                        تواصل معنا
                    </a>
                </div>
            </div>

            <nav class="nav flex-wrap align-items-end gap-1 pt-2">
                <a href="{{ route('home') }}" @class([
                    'nav-link px-3 py-2 rounded-0',
                    'bg-light text-black fw-bold' => request()->routeIs('home'),
                    'text-white' => !request()->routeIs('home'),
                ])>
                    الرئيسية
                </a>
                <a href="{{ route('meals.index') }}" @class([
                    'nav-link px-3 py-2 rounded-0',
                    'bg-light text-black fw-bold' => request()->routeIs('meals.*'),
                    'text-white' => !request()->routeIs('meals.*'),
                ])>
                    قائمة الطعام
                </a>
                <a href="{{ route('about') }}" @class([
                    'nav-link px-3 py-2 rounded-0',
                    'bg-light text-black fw-bold' => request()->routeIs('about'),
                    'text-white' => !request()->routeIs('about'),
                ])>
                    من نحن
                </a>
                <a href="{{ route('Q') }}" @class([
                    'nav-link px-3 py-2 rounded-0',
                    'bg-light text-black fw-bold' => request()->routeIs('Q'),
                    'text-white' => !request()->routeIs('Q'),
                ])>
                    الأسئلة الشائعة
                </a>
                <a href="{{ route('contact') }}" @class([
                    'nav-link px-3 py-2 rounded-0',
                    'bg-light text-black fw-bold' => request()->routeIs('contact'),
                    'text-white' => !request()->routeIs('contact'),
                ])>
                    تواصل معنا
                </a>
            </nav>
        </div>
    </header>

    <main class="container my-5 flex-grow-1">
        @yield('content')
    </main>

    <footer class="bg-black text-white text-center py-3 mt-auto">
        <div class="container">
            <small>جميع الحقوق محفوظة &copy; {{ date('Y') }} - مطعم ذائقة</small>
        </div>
    </footer>

</body>
</html>