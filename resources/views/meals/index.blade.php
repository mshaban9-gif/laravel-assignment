@extends('layout.app')

@section('title', 'قائمة الطعام - مطعم ذائقة')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold mb-0">قائمة الطعام</h2>
        <span class="badge bg-dark rounded-0 fs-6 px-3 py-2">عدد الوجبات: {{ count($meals) }}</span>
    </div>

    <div class="row g-4">
        @forelse($meals as $meal)
            <div class="col-md-4">
                <div @class([
                    'card h-100 rounded-0 shadow-sm',
                    'border-success border-2' => $loop->first,
                    'border-warning border-2' => $loop->last,
                ])>
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <span class="badge bg-dark rounded-0">#{{ $loop->iteration }}</span>
                            <div>
                                @if($loop->first)
                                    <span class="badge bg-success rounded-0">الأكثر طلباً</span>
                                @elseif($loop->last)
                                    <span class="badge bg-warning text-dark rounded-0">حلوى الختام</span>
                                @endif

                                @if($meal['price'] < 30)
                                    <span class="badge bg-danger rounded-0">عرض خاص</span>
                                @endif
                            </div>
                        </div>

                        <h5 class="card-title fw-bold">{{ $meal['name'] }}</h5>
                        <p class="text-muted small mb-2">التصنيف: {{ $meal['category'] }}</p>
                        <p class="card-text flex-grow-1">{{ $meal['description'] }}</p>

                        <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top">
                            <span class="fw-bold text-dark fs-5">{{ $meal['price'] }} ₪</span>
                            <a href="{{ route('meals.show', $meal['id']) }}" class="btn btn-outline-dark btn-sm rounded-0 px-3">
                                التفاصيل
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-light border rounded-0 text-center py-4">
                    لا يوجد عناصر حالياً
                </div>
            </div>
        @endforelse
    </div>
@endsection