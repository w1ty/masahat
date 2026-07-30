@extends('layouts.teacher-app')

@section('title', 'فحص الواجب - ' . $assignment->title)

@section('content')
<div class="mb-4">
    <a href="{{ route('teacher.assignments.index', $course->id) }}" class="text-muted small mb-1 d-inline-block">
        <i class="bi bi-arrow-right me-1"></i> العودة للواجبات
    </a>
    <h3 class="fw-bold mb-1">فحص التسليمات: {{ $assignment->title }}</h3>
    <p class="text-muted mb-0">الكورس: {{ $course->name }} | الدرجة الكلية: {{ $assignment->max_score }}</p>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-header bg-white py-3 border-0">
        <h5 class="fw-bold mb-0">تسليمات الطلاب ({{ $assignment->submissions->count() }})</h5>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>اسم الطالب</th>
                    <th>تاريخ التسليم</th>
                    <th>الملف المرفق / الملاحظات</th>
                    <th>الحالة</th>
                    <th>الدرجة</th>
                    <th>تقييم وتسجيل الدرجة</th>
                </tr>
            </thead>
            <tbody>
                @forelse($assignment->submissions as $sub)
                    <tr>
                        <td class="fw-bold">{{ $sub->student->full_name }}</td>
                        <td><small class="text-muted">{{ $sub->submitted_at->format('Y-m-d H:i') }}</small></td>
                        <td>
                            @if($sub->file_path)
                                <a href="{{ Storage::url($sub->file_path) }}" target="_blank" class="btn btn-sm btn-light border rounded-pill text-primary mb-1">
                                    <i class="bi bi-download me-1"></i> تنزيل حل الواجب
                                </a>
                            @endif
                            @if($sub->notes)
                                <p class="text-muted small mb-0">{{ $sub->notes }}</p>
                            @endif
                        </td>
                        <td>
                            @if($sub->status == 'graded')
                                <span class="badge bg-success-subtle text-success">تم التقييم</span>
                            @else
                                <span class="badge bg-warning-subtle text-warning">قيد الانتظار</span>
                            @endif
                        </td>
                        <td>
                            @if($sub->score !== null)
                                <span class="fw-bold text-success fs-6">{{ $sub->score }}</span> / {{ $assignment->max_score }}
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td style="min-width: 250px;">
                            <form method="POST" action="{{ route('teacher.assignments.grade', [$course->id, $assignment->id, $sub->id]) }}" class="row g-2">
                                @csrf
                                <div class="col-5">
                                    <input type="number" step="0.5" name="score" class="form-control form-control-sm" placeholder="الدرجة" value="{{ $sub->score }}" max="{{ $assignment->max_score }}" required>
                                </div>
                                <div class="col-7">
                                    <input type="text" name="feedback" class="form-control form-control-sm" placeholder="ملاحظة..." value="{{ $sub->feedback }}">
                                </div>
                                <div class="col-12 text-end">
                                    <button type="submit" class="btn btn-sm btn-success rounded-pill px-3 py-1">حفظ التقييم</button>
                                </div>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">لم يقم أي طالب بتسليم هذا الواجب بعد.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
