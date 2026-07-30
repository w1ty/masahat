@extends('layouts.teacher-app')

@section('title', 'الواجبات والتسليمات - ' . $course->name)

@section('content')
<div class="mb-4">
    <a href="{{ route('teacher.dashboard') }}" class="text-muted small mb-1 d-inline-block">
        <i class="bi bi-arrow-right me-1"></i> العودة للوحة التحكم
    </a>
    <h3 class="fw-bold mb-0">إدارة الواجبات والتكاليف: {{ $course->name }}</h3>
</div>

<div class="row g-4">
    <!-- Left Column: Add Assignment -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white py-3 border-0">
                <h5 class="fw-bold mb-0"><i class="bi bi-journal-plus me-2 text-dark"></i> إنشاء واجب جديد</h5>
            </div>
            <div class="card-body p-4">
                <form method="POST" action="{{ route('teacher.assignments.store', $course->id) }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">عنوان الواجب <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control" placeholder="مثال: الواجب الأول - تصميم واجهات" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">وصف الواجب / التعليمات</label>
                        <textarea name="description" class="form-control" rows="3" placeholder="اشرح المطلوب من الطلاب..."></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">تاريخ التسليم (الموعد النهائي)</label>
                        <input type="datetime-local" name="due_date" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">الدرجة الكلية <span class="text-danger">*</span></label>
                        <input type="number" step="0.5" name="max_score" class="form-control" value="10" required>
                    </div>

                    <div class="form-check mb-4">
                        <input class="form-check-input" type="checkbox" name="allow_late" value="1" id="allowLate">
                        <label class="form-check-label" for="allowLate">
                            السماح بالتسليم المتأخر
                        </label>
                    </div>

                    <button type="submit" class="btn btn-dark rounded-pill w-100">نشر الواجب للطلاب</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Right Column: Assignments List -->
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white py-3 border-0">
                <h5 class="fw-bold mb-0">قائمة الواجبات المنشورة</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>عنوان الواجب</th>
                                <th>الموعد النهائي</th>
                                <th>الدرجة</th>
                                <th>التسليمات</th>
                                <th>إجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($assignments as $assign)
                                <tr>
                                    <td class="fw-bold">{{ $assign->title }}</td>
                                    <td>
                                        @if($assign->due_date)
                                            <span class="badge bg-light text-dark border">{{ $assign->due_date->format('Y-m-d H:i') }}</span>
                                        @else
                                            <span class="text-muted small">بدون موعد محدد</span>
                                        @endif
                                    </td>
                                    <td><span class="fw-bold text-success">{{ $assign->max_score }}</span> درجة</td>
                                    <td>
                                        <span class="badge bg-primary-subtle text-primary fs-6 px-3 py-1">
                                            {{ $assign->submissions_count }} تسليم
                                        </span>
                                    </td>
                                    <td>
                                        <div class="d-flex gap-2">
                                            <a href="{{ route('teacher.assignments.show', [$course->id, $assign->id]) }}" class="btn btn-sm btn-primary rounded-pill">
                                                <i class="bi bi-eye-fill me-1"></i> فحص وتقييم
                                            </a>
                                            <form method="POST" action="{{ route('teacher.assignments.destroy', [$course->id, $assign->id]) }}" onsubmit="return confirm('هل أنت تأكد من الحذف؟')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger border-0">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">لم يتم إضافة أي واجبات بعد.</td>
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
