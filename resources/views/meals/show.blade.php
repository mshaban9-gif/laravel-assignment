@extends('layout.app')

@section('title', $meal['name'] . ' - مطعم ذائقة')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card rounded-0 border shadow-sm">
                <div class="card-header bg-black text-white rounded-0 d-flex justify-content-between align-items-center py-3">
                    <h4 class="mb-0 fw-bold">{{ $meal['name'] }}</h4>
                    <span class="badge bg-light text-black rounded-0">{{ $meal['category'] }}</span>
                </div>
                <div class="card-body p-4">
                    <p class="lead mb-4">{{ $meal['description'] }}</p>

                    <ul class="list-group list-group-flush mb-4 border-top border-bottom">
                        <li class="list-group-item d-flex justify-content-between py-3">
                            <strong>رقم الصنف:</strong>
                            <span>#{{ $meal['id'] }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between py-3">
                            <strong>السعر:</strong>
                            <span class="fw-bold text-dark">{{ $meal['price'] }} ₪</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between py-3">
                            <strong>السعرات الحرارية:</strong>
                            <span>{{ $meal['calories'] }} سعرة</span>
                        </li>
                    </ul>

                    <a href="{{ route('meals.index') }}" class="btn btn-dark rounded-0 px-4">
                        &rarr; الرجوع إلى قائمة الطعام
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection