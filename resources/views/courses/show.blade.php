@extends('layouts.app')

@section('title', $course->name)

@section('content')
<div class="container py-5">

    {{-- Breadcrumb --}}
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ url('/') }}" style="color: var(--secondary-dark);">الرئيسية</a></li>
            <li class="breadcrumb-item"><a href="{{ url('/') }}#courses" style="color: var(--secondary-dark);">الكورسات</a></li>
            <li class="breadcrumb-item active text-muted">{{ $course->name }}</li>
        </ol>
    </nav>

    <div class="row g-4">
        {{-- Main Content --}}
        <div class="col-lg-8">
            {{-- Course Image --}}
            @if($course->image)
                <img src="{{ Storage::url($course->image) }}"
                     class="w-100 rounded-4 mb-4 shadow-sm"
                     alt="{{ $course->name }}"
                     style="max-height: 380px; object-fit: cover;">
            @else
                <div class="w-100 rounded-4 mb-4 d-flex align-items-center justify-content-center"
                     style="height: 280px; background: linear-gradient(135deg, var(--bg-light), #dde9ff);">
                    <span style="font-size: 6rem;">📚</span>
                </div>
            @endif

            {{-- Title & Badge --}}
            <div class="d-flex align-items-start gap-3 mb-3">
                <span class="badge px-3 py-2 rounded-pill fw-semibold"
                      style="background: rgba(13,45,78,0.08); color: var(--primary-color); font-size: 0.8rem;">
                    {{ $course->course_number }}
                </span>
            </div>
            <h1 class="fw-bold mb-3" style="color: var(--primary-color); font-size: 2rem;">
                {{ $course->name }}
            </h1>

            {{-- Meta Info Row --}}
            <div class="d-flex flex-wrap gap-4 mb-4 text-muted" style="font-size: 0.9rem;">
                @if($course->trainer)
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-person-fill" style="color: var(--secondary-color);"></i>
                    <span>المدرب: <strong>{{ $course->trainer->full_name }}</strong></span>
                </div>
                @endif
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-clock-fill" style="color: var(--secondary-color);"></i>
                    <span>{{ $course->total_hours }} ساعة تدريبية</span>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-calendar-week-fill" style="color: var(--secondary-color);"></i>
                    <span>{{ $course->duration_days }} يوم</span>
                </div>
            </div>

            {{-- Description --}}
            @if($course->description)
                <div class="card border-0 rounded-4 p-4 mb-4" style="background: var(--bg-light);">
                    <h4 class="fw-bold mb-3" style="color: var(--primary-color);">
                        <i class="bi bi-file-text-fill me-2"></i> عن هذا الكورس
                    </h4>
                    <div class="text-muted" style="line-height: 1.8;">
                        {!! $course->description !!}
                    </div>
                </div>
            @endif
        </div>

        {{-- Sidebar: Enrollment Card --}}
        <div class="col-lg-4">
            <div class="card border-0 rounded-4 shadow-sm sticky-top" style="top: 100px;">
                <div class="card-body p-4">

                    {{-- Price --}}
                    <div class="text-center mb-4">
                        <div style="font-size: 2.5rem; font-weight: 800; color: var(--secondary-dark);">
                            {{ number_format($course->student_price) }}
                            <span style="font-size: 1rem; color: var(--text-muted-custom); font-weight: 600;">د.ل</span>
                        </div>
                        <div class="text-muted small">سعر الكورس</div>
                    </div>

                    {{-- Course Details --}}
                    <ul class="list-unstyled mb-4" style="font-size: 0.9rem;">
                        <li class="d-flex justify-content-between py-2 border-bottom">
                            <span class="text-muted"><i class="bi bi-calendar-check me-2"></i>تاريخ البداية</span>
                            <strong>{{ $course->start_date ? \Carbon\Carbon::parse($course->start_date)->format('d-m-Y') : 'قريباً' }}</strong>
                        </li>
                        <li class="d-flex justify-content-between py-2 border-bottom">
                            <span class="text-muted"><i class="bi bi-calendar-x me-2"></i>تاريخ الانتهاء</span>
                            <strong>{{ $course->end_date ? \Carbon\Carbon::parse($course->end_date)->format('d-m-Y') : 'غير محدد' }}</strong>
                        </li>
                        <li class="d-flex justify-content-between py-2 border-bottom">
                            <span class="text-muted"><i class="bi bi-alarm me-2"></i>التوقيت</span>
                            <strong>{{ $course->timing ?? 'غير محدد' }}</strong>
                        </li>
                        <li class="d-flex justify-content-between py-2 border-bottom">
                            <span class="text-muted"><i class="bi bi-grid me-2"></i>نوع الجدول</span>
                            <strong>{{ $course->schedule_type ?? 'غير محدد' }}</strong>
                        </li>
                        <li class="d-flex justify-content-between py-2">
                            <span class="text-muted"><i class="bi bi-people me-2"></i>الحد الأقصى</span>
                            <strong>{{ $course->max_students }} طالب</strong>
                        </li>
                    </ul>

                    {{-- CTA Button --}}
                    @auth('web')
                        @php
                            $isEnrolled = \App\Models\Enrollment::where('student_id', Auth::guard('web')->id())->where('course_id', $course->id)->exists();
                        @endphp
                        @if($isEnrolled)
                            <div class="d-grid mb-3">
                                <a href="{{ route('student.courses.show', $course->id) }}" class="btn btn-success btn-lg fw-bold py-3">
                                    <i class="bi bi-box-arrow-in-right me-2"></i> الدخول لمحتوى الكورس
                                </a>
                            </div>
                        @else
                            <form action="{{ route('student.courses.enroll', $course->id) }}" method="POST">
                                @csrf
                                <div class="d-grid mb-3">
                                    <button type="submit" class="btn btn-enroll btn-lg fw-bold py-3">
                                        <i class="bi bi-check-circle-fill me-2"></i> التسجيل في الكورس
                                    </button>
                                </div>
                            </form>
                            <p class="text-muted text-center mt-3 small">
                                سيتواصل معك فريقنا بعد التسجيل لتأكيد الالتحاق
                            </p>
                        @endif
                    @else
                        <div class="d-grid mb-3">
                            <a href="{{ route('register') }}" class="btn btn-enroll btn-lg fw-bold py-3">
                                <i class="bi bi-person-plus-fill me-2"></i> سجّل للالتحاق بالكورس
                            </a>
                        </div>
                        <div class="d-grid">
                            <a href="{{ route('login') }}" class="btn btn-outline-secondary rounded-pill py-2" style="font-size: 0.9rem;">
                                لديك حساب؟ تسجيل الدخول
                            </a>
                        </div>
                    @endauth
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
