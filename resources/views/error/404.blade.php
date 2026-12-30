@extends('layout.app')

@section('title', '404 - الصفحة غير موجودة')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-6 text-center">
            <div class="p-5 bg-light border rounded-0 shadow-sm">
                <h1 class="display-1 fw-bold text-dark mb-2">404</h1>
                <h3 class="fw-bold mb-3">الصفحة غير موجودة</h3>
                <p class="text-muted mb-4">
                    عذراً، الصفحة أو الوجبة التي تبحث عنها غير متوفرة حالياً أو ربما تم نقلها.
                </p>
                <a href="{{ route('home') }}" class="btn btn-dark rounded-0 px-4">
                    العودة إلى الصفحة الرئيسية
                </a>
            </div>
        </div>
    </div>
@endsection