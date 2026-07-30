@extends('layouts.teacher-app')

@section('title', 'تسجيل الحضور والغياب - ' . $course->name)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <a href="{{ route('teacher.dashboard') }}" class="text-muted small mb-1 d-inline-block">
            <i class="bi bi-arrow-right me-1"></i> العودة للوحة التحكم
        </a>
        <h3 class="fw-bold mb-0">تسجيل الحضور والغياب: {{ $course->name }}</h3>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-body p-4">
        <form method="GET" action="{{ route('teacher.attendance.index', $course->id) }}" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label fw-bold">اختر التاريخ</label>
                <input type="date" name="date" class="form-control" value="{{ $date }}" onchange="this.form.submit()">
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-primary rounded-pill">عرض السجل</button>
            </div>
        </form>
    </div>
</div>

<form method="POST" action="{{ route('teacher.attendance.store', $course->id) }}">
    @csrf
    <input type="hidden" name="date" value="{{ $date }}">

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-white py-3 border-0">
            <h5 class="fw-bold mb-0">قائمة الطلاب لتاريخ: {{ $date }}</h5>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>رقم الطالب</th>
                        <th>اسم الطالب</th>
                        <th>حالة الحضور</th>
                        <th>ملاحظات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($course->enrollments as $index => $enrollment)
                        @php
                            $student = $enrollment->student;
                            $att = $existingAttendances->get($student->id);
                            $currentStatus = $att ? $att->status : 'حاضر';
                            $currentNote = $att ? $att->note : '';
                        @endphp
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td><span class="badge bg-light text-dark border">{{ $student->student_number }}</span></td>
                            <td class="fw-bold">{{ $student->full_name }}</td>
                            <td>
                                <div class="btn-group" role="group">
                                    <input type="radio" class="btn-check" name="attendances[{{ $student->id }}][status]" id="status_present_{{ $student->id }}" value="حاضر" {{ $currentStatus == 'حاضر' ? 'checked' : '' }}>
                                    <label class="btn btn-outline-success btn-sm" for="status_present_{{ $student->id }}">حاضر</label>

                                    <input type="radio" class="btn-check" name="attendances[{{ $student->id }}][status]" id="status_absent_{{ $student->id }}" value="غائب" {{ $currentStatus == 'غائب' ? 'checked' : '' }}>
                                    <label class="btn btn-outline-danger btn-sm" for="status_absent_{{ $student->id }}">غائب</label>

                                    <input type="radio" class="btn-check" name="attendances[{{ $student->id }}][status]" id="status_late_{{ $student->id }}" value="متأخر" {{ $currentStatus == 'متأخر' ? 'checked' : '' }}>
                                    <label class="btn btn-outline-warning btn-sm" for="status_late_{{ $student->id }}">متأخر</label>
                                </div>
                            </td>
                            <td>
                                <input type="text" name="attendances[{{ $student->id }}][note]" class="form-control form-control-sm" placeholder="ملاحظة..." value="{{ $currentNote }}">
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">لا يوجد طلاب مسجلون في هذا الكورس.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($course->enrollments->isNotEmpty())
            <div class="card-footer bg-white p-3 text-end border-0">
                <button type="submit" class="btn btn-success rounded-pill px-4">
                    <i class="bi bi-save me-1"></i> حفظ الحضور والغياب
                </button>
            </div>
        @endif
    </div>
</form>
@endsection
