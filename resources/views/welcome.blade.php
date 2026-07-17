@extends('layouts.app')

@section('title', 'الرئيسية')
@section('meta_description', 'اكتشف أفضل الكورسات التدريبية في مساحات للتدريب وابدأ رحلتك التعليمية اليوم')

@section('content')

{{-- ===== HERO SECTION ===== --}}
<section class="hero-section text-white py-5">
    <div class="container py-4">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <div class="hero-badge mb-3">
                    <i class="bi bi-star-fill me-1"></i> المنصة الأولى للتدريب المهني
                </div>
                <h1 class="display-5 fw-bold mb-4">
                    ابدأ رحلتك التعليمية<br>
                    مع <span style="color: #6ee7b7;">مساحات للتدريب</span>
                </h1>
                <p class="lead mb-4">
                    اكتشف مئات الكورسات التدريبية المتخصصة، وطوّر مهاراتك مع نخبة من أفضل المدربين المحترفين.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="#courses" class="btn btn-lg px-5 py-3 fw-bold rounded-pill"
                       style="background: var(--secondary-color); color: #fff; font-size: 1rem;">
                        <i class="bi bi-grid-fill me-2"></i> تصفح الكورسات
                    </a>
                    @guest
                    <a href="{{ route('register') }}" class="btn btn-lg px-5 py-3 fw-bold rounded-pill"
                       style="background: rgba(255,255,255,0.12); color: #fff; border: 2px solid rgba(255,255,255,0.4);">
                        <i class="bi bi-person-plus-fill me-2"></i> سجّل مجاناً
                    </a>
                    @endguest
                </div>

                {{-- Stats --}}
                <div class="hero-stats d-flex flex-wrap gap-3 mt-5">
                    <div class="stat-item text-center">
                        <div class="stat-number">+50</div>
                        <div class="stat-label">كورس متاح</div>
                    </div>
                    <div class="stat-item text-center">
                        <div class="stat-number">+500</div>
                        <div class="stat-label">طالب مسجّل</div>
                    </div>
                    <div class="stat-item text-center">
                        <div class="stat-number">+20</div>
                        <div class="stat-label">مدرب محترف</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-5 d-none d-lg-flex justify-content-center align-items-center">
                <div class="text-center" style="font-size: 12rem; line-height: 1; filter: drop-shadow(0 20px 40px rgba(0,0,0,0.2));">
                    🎓
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ===== COURSES SECTION ===== --}}
<section id="courses" class="py-5 mt-3">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">الكورسات المتاحة</h2>
            <div class="section-divider mx-auto"></div>
            <p class="text-muted mt-3" style="max-width: 500px; margin: auto;">
                اختر من بين تشكيلة واسعة من الكورسات التدريبية المتخصصة في مختلف المجالات
            </p>
        </div>

        <div class="row g-4">
            @forelse($courses as $course)
                <div class="col-sm-6 col-lg-4">
                    <div class="card h-100 course-card shadow-sm">
                        {{-- Course Image --}}
                        @if($course->image)
                            <img src="{{ Storage::url($course->image) }}"
                                 class="card-img-top"
                                 alt="{{ $course->name }}"
                                 style="height: 200px; object-fit: cover;">
                        @else
                            <div class="no-image-placeholder">📚</div>
                        @endif

                        <div class="card-body p-4">
                            {{-- Badge & Price --}}
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <span class="course-badge badge" style="background: rgba(13,45,78,0.08); color: var(--primary-color);">
                                    {{ $course->course_number }}
                                </span>
                                <span class="price-tag">
                                    {{ number_format($course->student_price) }} <small class="text-muted fw-normal" style="font-size:0.7rem;">د.ل</small>
                                </span>
                            </div>

                            {{-- Title --}}
                            <h5 class="card-title mb-3">{{ $course->name }}</h5>

                            {{-- Meta --}}
                            <div class="mb-3">
                                @if($course->trainer)
                                    <div class="meta-item">
                                        <i class="bi bi-person-circle"></i>
                                        <span>{{ $course->trainer->full_name }}</span>
                                    </div>
                                @endif
                                @if($course->start_date)
                                    <div class="meta-item">
                                        <i class="bi bi-calendar3"></i>
                                        <span>{{ \Carbon\Carbon::parse($course->start_date)->format('d M Y') }}</span>
                                    </div>
                                @endif
                                <div class="meta-item">
                                    <i class="bi bi-clock"></i>
                                    <span>{{ $course->duration_days }} أيام · {{ $course->total_hours }} ساعة</span>
                                </div>
                                @if($course->timing)
                                    <div class="meta-item">
                                        <i class="bi bi-alarm"></i>
                                        <span>{{ $course->timing }}</span>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="card-footer bg-white border-0 p-4 pt-0">
                            @auth
                                <a href="{{ route('courses.show', $course->id) }}"
                                   class="btn btn-enroll w-100">
                                    <i class="bi bi-eye-fill me-2"></i> التفاصيل والتسجيل
                                </a>
                            @else
                                <a href="{{ route('register') }}"
                                   class="btn btn-enroll w-100">
                                    <i class="bi bi-person-plus-fill me-2"></i> سجّل للالتحاق
                                </a>
                            @endauth
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <div class="text-muted" style="font-size: 4rem;">📭</div>
                    <h4 class="text-muted mt-3">لا توجد كورسات متاحة حالياً</h4>
                    <p class="text-muted">سيتم إضافة كورسات جديدة قريباً، تابعنا!</p>
                </div>
            @endforelse
        </div>
    </div>
</section>

{{-- ===== WHY US SECTION ===== --}}
<section class="py-5" style="background: var(--bg-light);">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">لماذا مساحات للتدريب؟</h2>
            <div class="section-divider mx-auto"></div>
        </div>
        <div class="row g-4 text-center">
            <div class="col-md-4">
                <div class="p-4">
                    <div style="font-size:3rem; margin-bottom:1rem;">🏆</div>
                    <h5 class="fw-bold" style="color:var(--primary-color)">مدربون محترفون</h5>
                    <p class="text-muted">نخبة من أفضل المدربين ذوي الخبرة العملية في مختلف المجالات</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4">
                    <div style="font-size:3rem; margin-bottom:1rem;">📱</div>
                    <h5 class="fw-bold" style="color:var(--primary-color)">تعلّم بمرونة</h5>
                    <p class="text-muted">جداول دراسية مرنة تتناسب مع وقتك وتضمن أفضل تجربة تعليمية</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4">
                    <div style="font-size:3rem; margin-bottom:1rem;">🎓</div>
                    <h5 class="fw-bold" style="color:var(--primary-color)">شهادات معتمدة</h5>
                    <p class="text-muted">احصل على شهادات تدريبية معتمدة تعزز مسيرتك المهنية</p>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
