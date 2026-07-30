@extends('layouts.teacher-app')

@section('title', 'جدول المحاضرات - ' . $course->name)

@section('content')
<div class="mb-4">
    <a href="{{ route('teacher.dashboard') }}" class="text-muted small mb-1 d-inline-block">
        <i class="bi bi-arrow-right me-1"></i> العودة للوحة التحكم
    </a>
    <h3 class="fw-bold mb-0">جدول المحاضرات والتواصل: {{ $course->name }}</h3>
</div>

<div class="row g-4">
    <!-- Left Column: Add Schedule & Communication Link -->
    <div class="col-lg-5">
        <!-- Communication Link Box -->
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-header bg-white py-3 border-0">
                <h5 class="fw-bold mb-0"><i class="bi bi-telegram me-2 text-primary"></i> رابط مجموعة التلقرام</h5>
            </div>
            <div class="card-body p-4">
                <form method="POST" action="{{ route('teacher.schedule.communication', $course->id) }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">رابط التلقرام للطلاب</label>
                        <input type="url" name="telegram_link" class="form-control" placeholder="https://t.me/your_group" value="{{ optional($course->enrollments->first())->telegram_link }}">
                    </div>
                    <button type="submit" class="btn btn-outline-primary rounded-pill w-100">تحديث رابط المجموعة</button>
                </form>
            </div>
        </div>

        <!-- Add Lecture Form -->
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white py-3 border-0">
                <h5 class="fw-bold mb-0"><i class="bi bi-plus-circle me-2 text-success"></i> نشر محاضرة جديدة</h5>
            </div>
            <div class="card-body p-4">
                <form method="POST" action="{{ route('teacher.schedule.store', $course->id) }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">التاريخ <span class="text-danger">*</span></label>
                        <input type="date" name="date" class="form-control" required value="{{ date('Y-m-d') }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">عنوان / موضوع المحاضرة <span class="text-danger">*</span></label>
                        <input type="text" name="topic" class="form-control" placeholder="مثال: مقدمة في خوارزميات البرمجة" required>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label">وقت البدء</label>
                            <input type="time" name="start_time" class="form-control">
                        </div>
                        <div class="col-6">
                            <label class="form-label">وقت الانتهاء</label>
                            <input type="time" name="end_time" class="form-control">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">القاعة / المكان</label>
                        <input type="text" name="location" class="form-control" placeholder="مثال: قاعة 101">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">ملاحظات إضافية</label>
                        <textarea name="notes" class="form-control" rows="2"></textarea>
                    </div>
                    <button type="submit" class="btn btn-success rounded-pill w-100">نشر المحاضرة</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Right Column: Schedules List -->
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white py-3 border-0">
                <h5 class="fw-bold mb-0">جدول المحاضرات المنشور</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>التاريخ</th>
                                <th>الموضوع</th>
                                <th>التوقيت</th>
                                <th>المكان</th>
                                <th>إجراء</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($schedules as $sched)
                                <tr>
                                    <td class="fw-bold text-primary">{{ $sched->date }}</td>
                                    <td>{{ $sched->topic }}</td>
                                    <td>{{ $sched->start_time ?? '-' }} {{ $sched->end_time ? 'إلى ' . $sched->end_time : '' }}</td>
                                    <td><span class="badge bg-light text-dark border">{{ $sched->location ?? 'غير محدد' }}</span></td>
                                    <td>
                                        <form method="POST" action="{{ route('teacher.schedule.destroy', [$course->id, $sched->id]) }}" onsubmit="return confirm('هل أنت تأكد من الحذف؟')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger border-0">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">لم يتم إضافة أي محاضرات بعد.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
