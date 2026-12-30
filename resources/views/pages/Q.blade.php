@extends('layout.app')

@section('title', 'الأسئلة الشائعة - مطعم ذائقة')

@section('content')
    <div class="card rounded-0 border shadow-sm">
        <div class="card-body p-4 p-md-5">
            <h2 class="fw-bold mb-4">الأسئلة الشائعة</h2>

            <div class="mb-4 pb-3 border-bottom">
                <h5 class="fw-bold">هل تتوفر خدمة التوصيل؟</h5>
                <p class="text-muted mb-0">نعم، نوفر خدمة التوصيل السريع لجميع المناطق القريبة طوال ساعات العمل.</p>
            </div>

            <div class="mb-4 pb-3 border-bottom">
                <h5 class="fw-bold">هل الوجبات محضّرة يومياً؟</h5>
                <p class="text-muted mb-0">بالتأكيد، جميع مكوناتنا طازجة وتُحضّر يومياً عند الطلب.</p>
            </div>

            <div>
                <h5 class="fw-bold">كيف يمكنني الاطلاع على الأسعار والوجبات؟</h5>
                <p class="text-muted mb-2">يمكنك تصفح جميع الوجبات مع الأسعار والسعرات الحرارية مباشرة من صفحة القائمة.</p>
                <a href="{{ route('meals.index') }}" class="btn btn-dark btn-sm rounded-0">
                    الانتقال إلى الوجبات
                </a>
            </div>
        </div>
    </div>
@endsection