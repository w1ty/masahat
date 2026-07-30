@extends('layouts.teacher-app')

@section('title', 'دفتر الدرجات - ' . $course->name)

@section('content')
<div class="mb-4">
    <a href="{{ route('teacher.dashboard') }}" class="text-muted small mb-1 d-inline-block">
        <i class="bi bi-arrow-right me-1"></i> العودة للوحة التحكم
    </a>
    <h3 class="fw-bold mb-0">دفتر الدرجات والنتائج: {{ $course->name }}</h3>
</div>

<div class="row g-4">
    <!-- Left Column: Add Grade -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white py-3 border-0">
                <h5 class="fw-bold mb-0"><i class="bi bi-plus-circle me-2 text-warning"></i> رصد نتيجة طالب</h5>
            </div>
            <div class="card-body p-4">
                <form method="POST" action="{{ route('teacher.grades.store', $course->id) }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">الطالب <span class="text-danger">*</span></label>
                        <select name="student_id" class="form-select" required>
                            <option value="">-- اختر الطالب --</option>
                            @foreach($course->enrollments as $enrollment)
                                <option value="{{ $enrollment->student->id }}">{{ $enrollment->student->full_name }} ({{ $enrollment->student->student_number }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">عنوان التقييم / الاختبار <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control" placeholder="مثال: الاختبار النصفي، الواجب الأول" required>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label">الدرجة <span class="text-danger">*</span></label>
                            <input type="number" step="0.5" name="score" class="form-control" placeholder="18" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label">من الكلية <span class="text-danger">*</span></label>
                            <input type="number" step="0.5" name="max_score" class="form-control" value="20" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">ملاحظات / تعقيب</label>
                        <textarea name="feedback" class="form-control" rows="2" placeholder="ممتاز، يحتاج لتركيز أكثر..."></textarea>
                    </div>

                    <button type="submit" class="btn btn-warning text-dark fw-bold rounded-pill w-100">رصد وتعميم النتيجة</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Right Column: Grades Table -->
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white py-3 border-0">
                <h5 class="fw-bold mb-0">نتائج الطلاب المرصودة</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>اسم الطالب</th>
                                <th>التقييم</th>
                                <th>الدرجة</th>
                                <th>ملاحظات</th>
                                <th>التاريخ</th>
                                <th>إجراء</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($grades as $grade)
                                <tr>
                                    <td class="fw-bold">{{ $grade->student->full_name }}</td>
                                    <td><span class="badge bg-light text-dark border">{{ $grade->title }}</span></td>
                                    <td>
                                        <span class="fw-bold text-success fs-6">{{ $grade->score }}</span>
                                        <small class="text-muted">/ {{ $grade->max_score }}</small>
                                    </td>
                                    <td><small class="text-muted">{{ $grade->feedback ?? '-' }}</small></td>
                                    <td><small class="text-muted">{{ $grade->created_at->format('Y-m-d') }}</small></td>
                                    <td>
                                        <form method="POST" action="{{ route('teacher.grades.destroy', [$course->id, $grade->id]) }}" onsubmit="return confirm('هل أنت تأكد من حذف النتيجة؟')">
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
                                    <td colspan="6" class="text-center py-4 text-muted">لم يتم رصد أي نتائج بعد.</td>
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
