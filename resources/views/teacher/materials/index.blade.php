@extends('layouts.teacher-app')

@section('title', 'المواد والملاحظات - ' . $course->name)

@section('content')
<div class="mb-4">
    <a href="{{ route('teacher.dashboard') }}" class="text-muted small mb-1 d-inline-block">
        <i class="bi bi-arrow-right me-1"></i> العودة للوحة التحكم
    </a>
    <h3 class="fw-bold mb-0">المواد الدراسية والملاحظات: {{ $course->name }}</h3>
</div>

<div class="row g-4">
    <!-- Left Column: Add Material -->
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white py-3 border-0">
                <h5 class="fw-bold mb-0"><i class="bi bi-cloud-upload me-2 text-success"></i> رفع مادة دراسية / ملاحظة</h5>
            </div>
            <div class="card-body p-4">
                <form method="POST" action="{{ route('teacher.materials.store', $course->id) }}" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">العنوان <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control" placeholder="مثال: ملخص الفصل الأول" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">نوع المادة <span class="text-danger">*</span></label>
                        <select name="type" class="form-select" required id="materialTypeSelect" onchange="toggleMaterialInputs()">
                            <option value="ملاحظات">ملاحظات نصية</option>
                            <option value="ملف">ملف (PDF/Word/صورة)</option>
                            <option value="رابط">رابط خارجي (YouTube/Drive)</option>
                        </select>
                    </div>

                    <div class="mb-3" id="contentGroup">
                        <label class="form-label">المحتوى / النص</label>
                        <textarea name="content" class="form-control" rows="4" placeholder="اكتب الملاحظات أو الشرح هنا..."></textarea>
                    </div>

                    <div class="mb-3 d-none" id="fileGroup">
                        <label class="form-label">اختر الملف</label>
                        <input type="file" name="file" class="form-control">
                    </div>

                    <div class="mb-3 d-none" id="urlGroup">
                        <label class="form-label">الرابط الخارجي</label>
                        <input type="url" name="external_url" class="form-control" placeholder="https://...">
                    </div>

                    <button type="submit" class="btn btn-success rounded-pill w-100">نشر وتعميم للطلاب</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Right Column: Materials List -->
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white py-3 border-0">
                <h5 class="fw-bold mb-0">المواد المنشورة</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>النوع</th>
                                <th>العنوان</th>
                                <th>تاريخ النشر</th>
                                <th>إجراء</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($materials as $mat)
                                <tr>
                                    <td>
                                        @if($mat->type == 'ملف')
                                            <span class="badge bg-danger-subtle text-danger"><i class="bi bi-file-earmark-pdf me-1"></i> ملف</span>
                                        @elseif($mat->type == 'رابط')
                                            <span class="badge bg-primary-subtle text-primary"><i class="bi bi-link-45deg me-1"></i> رابط</span>
                                        @else
                                            <span class="badge bg-info-subtle text-info"><i class="bi bi-card-text me-1"></i> ملاحظات</span>
                                        @endif
                                    </td>
                                    <td class="fw-bold">
                                        {{ $mat->title }}
                                        @if($mat->file_path)
                                            <div class="mt-1">
                                                <a href="{{ Storage::url($mat->file_path) }}" target="_blank" class="btn btn-sm btn-light border rounded-pill text-primary">
                                                    <i class="bi bi-download me-1"></i> تنزيل الملف
                                                </a>
                                            </div>
                                        @endif
                                        @if($mat->external_url)
                                            <div class="mt-1">
                                                <a href="{{ $mat->external_url }}" target="_blank" class="btn btn-sm btn-light border rounded-pill text-primary">
                                                    <i class="bi bi-box-arrow-up-right me-1"></i> فتح الرابط
                                                </a>
                                            </div>
                                        @endif
                                        @if($mat->content)
                                            <p class="text-muted small mb-0 mt-1">{{ Str::limit($mat->content, 80) }}</p>
                                        @endif
                                    </td>
                                    <td>{{ $mat->created_at->format('Y-m-d') }}</td>
                                    <td>
                                        <form method="POST" action="{{ route('teacher.materials.destroy', [$course->id, $mat->id]) }}" onsubmit="return confirm('هل أنت تأكد من الحذف؟')">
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
                                    <td colspan="4" class="text-center py-4 text-muted">لم يتم إضافة أي مواد دراسية بعد.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@section('scripts')
<script>
function toggleMaterialInputs() {
    const type = document.getElementById('materialTypeSelect').value;
    document.getElementById('contentGroup').classList.toggle('d-none', type !== 'ملاحظات');
    document.getElementById('fileGroup').classList.toggle('d-none', type !== 'ملف');
    document.getElementById('urlGroup').classList.toggle('d-none', type !== 'رابط');
}
</script>
@endsection
@endsection
