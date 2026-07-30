@extends('layouts.teacher-app')

@section('title', 'لوحة تحكم المدرب')

@section('content')
<div class="row g-4 mb-4">
    <!-- Stat 1 -->
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-4 p-4 text-white" style="background: linear-gradient(135deg, #0d2d4e, #1a4a7a);">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-white-50 mb-2">الكورسات التي أدرسها</h6>
                    <h2 class="fw-bold mb-0">{{ $courses->count() }}</h2>
                </div>
                <div style="font-size: 2.5rem; opacity: 0.8;">📚</div>
            </div>
        </div>
    </div>

    <!-- Stat 2 -->
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-4 p-4 text-white" style="background: linear-gradient(135deg, #10b981, #059669);">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-white-50 mb-2">إجمالي الطلاب المسجلين</h6>
                    <h2 class="fw-bold mb-0">{{ $courses->sum('enrollments_count') }}</h2>
                </div>
                <div style="font-size: 2.5rem; opacity: 0.8;">👨‍🎓</div>
            </div>
        </div>
    </div>

    <!-- Stat 3 -->
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-4 p-4 text-white" style="background: linear-gradient(135deg, #f59e0b, #d97706);">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-white-50 mb-2">المحاضرات القادمة</h6>
                    <h2 class="fw-bold mb-0">{{ $upcomingLectures->count() }}</h2>
                </div>
                <div style="font-size: 2.5rem; opacity: 0.8;">🗓️</div>
            </div>
        </div>
    </div>
</div>

<h4 class="fw-bold mb-3" style="color: var(--primary-color);">كورساتي التدريبية</h4>
<div class="row g-4 mb-5">
    @forelse($courses as $course)
        <div class="col-md-6 col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="badge px-3 py-2 rounded-pill" style="background: rgba(13,45,78,0.08); color: var(--primary-color);">
                            {{ $course->course_number }}
                        </span>
                        <span class="badge bg-success-subtle text-success px-3 py-2 rounded-pill">
                            {{ $course->enrollments_count }} طالب
                        </span>
                    </div>

                    <h5 class="fw-bold mb-3">{{ $course->name }}</h5>

                    <div class="d-grid gap-2">
                        <a href="{{ route('teacher.attendance.index', $course->id) }}" class="btn btn-sm btn-outline-primary rounded-pill">
                            <i class="bi bi-person-check-fill me-1"></i> تسجيل الحضور والغياب
                        </a>
                        <a href="{{ route('teacher.schedule.index', $course->id) }}" class="btn btn-sm btn-outline-secondary rounded-pill">
                            <i class="bi bi-calendar-event me-1"></i> جدول المحاضرات والقروب
                        </a>
                        <a href="{{ route('teacher.materials.index', $course->id) }}" class="btn btn-sm btn-outline-success rounded-pill">
                            <i class="bi bi-file-earmark-text me-1"></i> المواد والملاحظات
                        </a>
                        <a href="{{ route('teacher.grades.index', $course->id) }}" class="btn btn-sm btn-outline-warning rounded-pill">
                            <i class="bi bi-award me-1"></i> دفتر الدرجات
                        </a>
                        <a href="{{ route('teacher.assignments.index', $course->id) }}" class="btn btn-sm btn-outline-dark rounded-pill">
                            <i class="bi bi-journal-upload me-1"></i> الواجبات والتسليمات
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12 text-center py-5">
            <p class="text-muted">لا توجد كورسات مخصصة لك حالياً.</p>
        </div>
    @endforelse
</div>
@endsection
