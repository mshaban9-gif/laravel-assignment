@extends('layout.app')

@section('title', 'الرئيسية - مطعم ذائقة')

@section('content')
    <div class="p-5 mb-4 bg-light rounded-0 border text-center">
        <h1 class="display-5 fw-bold mb-3">أهلاً بكم في مطعم ذَائِقَة</h1>
        <p class="fs-5 text-muted mb-4">نقدم لكم أشهى المأكولات الشرقية والغربية المحضّرة يومياً بأجود المكونات الطازجة.</p>
        <a href="{{ route('meals.index') }}" class="btn btn-dark btn-lg rounded-0 px-4">
            تصفح قائمة الوجبات
        </a>
    </div>

    <div class="row g-4 text-center">
        <div class="col-md-4">
            <div class="p-4 border h-100">
                <h5 class="fw-bold">مكونات طازجة</h5>
                <p class="text-muted mb-0">نختار أفضل اللحوم والخضروات يومياً لضمان أعلى جودة.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-4 border h-100">
                <h5 class="fw-bold">نكهة أصيلة</h5>
                <p class="text-muted mb-0">وصفات تقليدية بلمسة عصرية ترضي جميع الأذواق.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-4 border h-100">
                <h5 class="fw-bold">خدمة سريعة</h5>
                <p class="text-muted mb-0">فريق محترف يسعد بخدمتكم وتقديم طلباتكم بسرعة وإتقان.</p>
            </div>
        </div>
    </div>
@endsection