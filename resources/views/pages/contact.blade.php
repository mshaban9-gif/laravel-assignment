@extends('layout.app')

@section('title', 'تواصل معنا - مطعم ذائقة')

@section('content')
    <div class="card rounded-0 border shadow-sm">
        <div class="card-body p-4 p-md-5">
            <h2 class="fw-bold mb-4">تواصل معنا</h2>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="p-3 bg-light border h-100">
                        <h6 class="fw-bold">العنوان</h6>
                        <p class="text-muted mb-0">الشارع الرئيسي - وسط المدينة</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-3 bg-light border h-100">
                        <h6 class="fw-bold">رقم الهاتف</h6>
                        <p class="text-muted mb-0">059-000-0000</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-3 bg-light border h-100">
                        <h6 class="fw-bold">ساعات العمل</h6>
                        <p class="text-muted mb-0">يومياً من 11:00 صباحاً حتى 12:00 منتصف الليل</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection