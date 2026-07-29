@extends('layouts.app')

@section('title', 'كورس: ' . $course->name)

@section('content')
<div class="container py-4">

    <!-- Header & Telegram Banner -->
    <div class="card border-0 shadow-sm rounded-4 p-4 mb-4" style="background: linear-gradient(135deg, var(--primary-color), var(--primary-light)); color: white;">
        <div class="row align-items-center">
            <div class="col-md-8">
                <span class="badge mb-2" style="background: rgba(255,255,255,0.2); color: white;">{{ $course->course_number }}</span>
                <h2 class="fw-bold mb-2">{{ $course->name }}</h2>
                @if($course->trainer)
                    <p class="mb-0 text-white-50"><i class="bi bi-person-circle me-1"></i> أستاذ المادة: {{ $course->trainer->full_name }}</p>
                @endif
            </div>
            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                @if($enrollment->telegram_link)
                    <a href="{{ $enrollment->telegram_link }}" target="_blank" class="btn btn-lg rounded-pill fw-bold text-white shadow-sm" style="background: #229ED9;">
                        <i class="bi bi-telegram me-2"></i> الانضمام لمجموعة التلقرام
                    </a>
                @else
                    <span class="badge bg-white bg-opacity-25 p-3 rounded-pill">رابط مجموعة التلقرام سيتاح قريباً</span>
                @endif
            </div>
        </div>
    </div>

    <!-- Tabs Navigation -->
    <ul class="nav nav-pills custom-pills mb-4 gap-2 border-bottom pb-3" id="courseTab" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active rounded-pill fw-bold" id="schedule-tab" data-bs-toggle="tab" data-bs-target="#schedule" type="button" role="tab">
                <i class="bi bi-calendar-event me-1"></i> جدول المحاضرات
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link rounded-pill fw-bold" id="materials-tab" data-bs-toggle="tab" data-bs-target="#materials" type="button" role="tab">
                <i class="bi bi-file-earmark-text me-1"></i> المواد والملخصات ({{ $materials->count() }})
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link rounded-pill fw-bold" id="assignments-tab" data-bs-toggle="tab" data-bs-target="#assignments" type="button" role="tab">
                <i class="bi bi-journal-upload me-1"></i> الواجبات والتسليم ({{ $assignments->count() }})
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link rounded-pill fw-bold" id="grades-tab" data-bs-toggle="tab" data-bs-target="#grades" type="button" role="tab">
                <i class="bi bi-award me-1"></i> درجاتي وحضوري
            </button>
        </li>
    </ul>

    <!-- Tabs Content -->
    <div class="tab-content" id="courseTabContent">

        <!-- TAB 1: Lecture Schedule -->
        <div class="tab-pane fade show active" id="schedule" role="tabpanel">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white py-3 border-0">
                    <h5 class="fw-bold mb-0">مواعيد ومواضيع المحاضرات</h5>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>التاريخ</th>
                                <th>موضوع المحاضرة</th>
                                <th>التوقيت</th>
                                <th>القاعة / المكان</th>
                                <th>ملاحظات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($schedules as $sched)
                                <tr>
                                    <td class="fw-bold text-primary">{{ $sched->date }}</td>
                                    <td class="fw-bold">{{ $sched->topic }}</td>
                                    <td>{{ $sched->start_time ?? '-' }} {{ $sched->end_time ? 'إلى ' . $sched->end_time : '' }}</td>
                                    <td><span class="badge bg-light text-dark border">{{ $sched->location ?? 'القاعة الدراسية' }}</span></td>
                                    <td><small class="text-muted">{{ $sched->notes ?? '-' }}</small></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">لم يتم إضافة جدول المحاضرات بعد.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- TAB 2: Materials & Notes -->
        <div class="tab-pane fade" id="materials" role="tabpanel">
            <div class="row g-4">
                @forelse($materials as $mat)
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm rounded-4 h-100 p-4">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <span class="badge bg-primary-subtle text-primary">{{ $mat->type }}</span>
                                <small class="text-muted">{{ $mat->created_at->format('Y-m-d') }}</small>
                            </div>
                            <h5 class="fw-bold mb-2">{{ $mat->title }}</h5>
                            @if($mat->content)
                                <p class="text-muted small mb-3" style="line-height: 1.7;">{{ $mat->content }}</p>
                            @endif

                            <div class="mt-auto">
                                @if($mat->file_path)
                                    <a href="{{ Storage::url($mat->file_path) }}" target="_blank" class="btn btn-outline-primary rounded-pill btn-sm w-100">
                                        <i class="bi bi-download me-1"></i> تحميل الملف المرفق
                                    </a>
                                @endif
                                @if($mat->external_url)
                                    <a href="{{ $mat->external_url }}" target="_blank" class="btn btn-outline-success rounded-pill btn-sm w-100">
                                        <i class="bi bi-box-arrow-up-right me-1"></i> فتح الرابط الخارجي
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <p class="text-muted fs-5">لا توجد مواد دراسية أو ملخصات مرفوعة حتى الآن.</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- TAB 3: Assignments & Online Submissions -->
        <div class="tab-pane fade" id="assignments" role="tabpanel">
            <div class="row g-4">
                @forelse($assignments as $assign)
                    @php
                        $submission = $assign->submissions->first();
                    @endphp
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge bg-dark">{{ $assign->max_score }} درجة</span>
                                @if($assign->due_date)
                                    <small class="text-danger fw-bold"><i class="bi bi-clock me-1"></i>الموعد: {{ $assign->due_date->format('Y-m-d H:i') }}</small>
                                @endif
                            </div>
                            <h5 class="fw-bold mb-2">{{ $assign->title }}</h5>
                            @if($assign->description)
                                <p class="text-muted small mb-3">{{ $assign->description }}</p>
                            @endif

                            <hr>

                            <!-- Submission Status / Form -->
                            @if($submission)
                                <div class="alert alert-success border-0 rounded-3 mb-0">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <strong class="text-success"><i class="bi bi-check-circle-fill me-1"></i> تم تسليم الواجب</strong>
                                        <small class="text-muted">{{ $submission->submitted_at->format('Y-m-d H:i') }}</small>
                                    </div>
                                    @if($submission->status == 'graded')
                                        <div class="mt-2 pt-2 border-top">
                                            <span class="fw-bold text-dark">الدرجة المستحقة: {{ $submission->score }} / {{ $assign->max_score }}</span>
                                            @if($submission->feedback)
                                                <p class="text-muted small mb-0 mt-1">ملاحظة الاستاذ: {{ $submission->feedback }}</p>
                                            @endif
                                        </div>
                                    @else
                                        <small class="text-muted">في انتظار تقييم أستاذ المادة.</small>
                                    @endif
                                </div>
                            @else
                                <form method="POST" action="{{ route('student.assignments.submit', $assign->id) }}" enctype="multipart/form-data">
                                    @csrf
                                    <div class="mb-2">
                                        <label class="form-label small fw-bold">إرفاق ملف الإجابة (PDF/Word/صورة)</label>
                                        <input type="file" name="file" class="form-control form-control-sm">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label small fw-bold">أو كتابة ملاحظات الإجابة</label>
                                        <textarea name="notes" class="form-control form-control-sm" rows="2" placeholder="اكتب إجابتك أو ملاحظاتك هنا..."></textarea>
                                    </div>
                                    <button type="submit" class="btn btn-primary rounded-pill btn-sm w-100 fw-bold">
                                        <i class="bi bi-send-fill me-1"></i> تسليم الواجب الآن
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <p class="text-muted fs-5">لا توجد واجبات أو تكاليف مطلوبة حالياً.</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- TAB 4: Grades & Attendance -->
        <div class="tab-pane fade" id="grades" role="tabpanel">
            <div class="row g-4">
                <!-- Grades Card -->
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-header bg-white py-3 border-0">
                            <h5 class="fw-bold mb-0"><i class="bi bi-award text-warning me-2"></i> درجاتي في الكورس</h5>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>الاختبار / التقييم</th>
                                        <th>الدرجة</th>
                                        <th>تعقيب الأستاذ</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($grades as $grd)
                                        <tr>
                                            <td class="fw-bold">{{ $grd->title }}</td>
                                            <td><span class="badge bg-success-subtle text-success fs-6">{{ $grd->score }} / {{ $grd->max_score }}</span></td>
                                            <td><small class="text-muted">{{ $grd->feedback ?? '-' }}</small></td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="text-center py-4 text-muted">لم تُنشر أي درجات لك بعد.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Attendance History Card -->
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-header bg-white py-3 border-0">
                            <h5 class="fw-bold mb-0"><i class="bi bi-person-check text-success me-2"></i> سجل الحضور والغياب</h5>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>التاريخ</th>
                                        <th>الحالة</th>
                                        <th>ملاحظة</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($attendances as $att)
                                        <tr>
                                            <td>{{ $att->date }}</td>
                                            <td>
                                                @if($att->status == 'حاضر')
                                                    <span class="badge bg-success-subtle text-success">حاضر</span>
                                                @elseif($att->status == 'غائب')
                                                    <span class="badge bg-danger-subtle text-danger">غائب</span>
                                                @else
                                                    <span class="badge bg-warning-subtle text-warning">متأخر</span>
                                                @endif
                                            </td>
                                            <td><small class="text-muted">{{ $att->note ?? '-' }}</small></td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="text-center py-4 text-muted">لا توجد سجلات حضور مسجلة لك بعد.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
