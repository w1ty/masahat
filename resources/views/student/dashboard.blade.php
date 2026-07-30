@extends('layouts.app')

@section('title', 'كورساتي')

@section('content')
<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1" style="color: var(--primary-color);">كورساتي المسجل فيها</h3>
            <p class="text-muted mb-0">تابع كورساتك، المحاضرات، الدرجات والمواد الدراسية</p>
        </div>
        <a href="{{ route('student.profile.edit') }}" class="btn btn-outline-primary rounded-pill">
            <i class="bi bi-person-gear me-1"></i> الملف الشخصي والصورة
        </a>
    </div>

    <div class="row g-4">
        @forelse($enrollments as $enrollment)
            @php $course = $enrollment->course; @endphp
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 course-card shadow-sm border-0 rounded-4 overflow-hidden">
                    @if($course->image)
                        <img src="{{ Storage::url($course->image) }}" class="card-img-top" alt="{{ $course->name }}" style="height: 180px; object-fit: cover;">
                    @else
                        <div class="no-image-placeholder" style="height: 180px;">📚</div>
                    @endif
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge" style="background: rgba(13,45,78,0.08); color: var(--primary-color);">
                                {{ $course->course_number }}
                            </span>
                            @if($enrollment->amount_remaining <= 0)
                                <span class="badge bg-success-subtle text-success">خالص الرسوم</span>
                            @else
                                <span class="badge bg-warning-subtle text-warning">متبقي: {{ number_format($enrollment->amount_remaining) }} د.ل</span>
                            @endif
                        </div>

                        <h5 class="fw-bold mb-3">{{ $course->name }}</h5>

                        @if($course->trainer)
                            <p class="text-muted small mb-2">
                                <i class="bi bi-person-fill me-1" style="color: var(--secondary-color);"></i> المدرب: {{ $course->trainer->full_name }}
                            </p>
                        @endif

                        @if($enrollment->telegram_link)
                            <div class="mb-3">
                                <a href="{{ $enrollment->telegram_link }}" target="_blank" class="badge bg-primary-subtle text-primary p-2 text-decoration-none d-inline-block">
                                    <i class="bi bi-telegram me-1"></i> رابط مجموعة التلقرام
                                </a>
                            </div>
                        @endif
                    </div>
                    <div class="card-footer bg-white border-0 p-4 pt-0">
                        <a href="{{ route('student.courses.show', $course->id) }}" class="btn btn-enroll w-100 fw-bold">
                            <i class="bi bi-door-open-fill me-2"></i> دخول الكورس
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <div style="font-size: 4rem;">🎒</div>
                <h4 class="text-muted mt-3">أنت غير مسجل في أي كورس حالياً.</h4>
                <p class="text-muted">تصفح الكورسات المتاحة في الصفحة الرئيسية واشترك في كورس جديد!</p>
                <a href="{{ url('/') }}#courses" class="btn btn-primary rounded-pill px-4 mt-2">تصفح الكورسات المتاحة</a>
            </div>
        @endforelse
    </div>
</div>
@endsection
