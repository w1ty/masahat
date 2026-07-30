@extends('layouts.app')

@section('title', 'الملف الشخصي')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white py-3 border-0 text-center">
                    <h4 class="fw-bold mb-0">تعديل الملف الشخصي والصورة</h4>
                </div>
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('student.profile.update') }}" enctype="multipart/form-data">
                        @csrf

                        <!-- Avatar Preview & Upload -->
                        <div class="text-center mb-4">
                            <div class="position-relative d-inline-block">
                                @if($student->avatar)
                                    <img src="{{ Storage::url($student->avatar) }}" alt="Avatar" class="rounded-circle shadow-sm" style="width: 120px; height: 120px; object-fit: cover; border: 3px solid var(--secondary-color);">
                                @else
                                    <div class="rounded-circle shadow-sm d-flex align-items-center justify-content-center text-white fw-bold mx-auto" style="width: 120px; height: 120px; background: var(--primary-color); font-size: 3rem;">
                                        {{ mb_substr($student->full_name, 0, 1) }}
                                    </div>
                                @endif
                            </div>
                            <div class="mt-3">
                                <label for="avatarInput" class="btn btn-sm btn-outline-primary rounded-pill">
                                    <i class="bi bi-camera-fill me-1"></i> تغيير صورة البروفايل (PFP)
                                </label>
                                <input type="file" name="avatar" id="avatarInput" class="d-none" onchange="this.form.submit()">
                            </div>
                            @error('avatar')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <hr class="my-4">

                        <!-- Details -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">الاسم الرباعي <span class="text-danger">*</span></label>
                            <input type="text" name="full_name" class="form-control" value="{{ old('full_name', $student->full_name) }}" required>
                            @error('full_name')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">رقم الطالب</label>
                            <input type="text" class="form-control" value="{{ $student->student_number }}" disabled readonly>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">رقم الهاتف</label>
                            <input type="text" class="form-control" value="{{ $student->phone }}" disabled readonly>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">البريد الإلكتروني</label>
                            <input type="email" class="form-control" value="{{ $student->email ?? 'غير محدد' }}" disabled readonly>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">العنوان <span class="text-danger">*</span></label>
                            <input type="text" name="address" class="form-control" value="{{ old('address', $student->address) }}" required>
                            @error('address')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary rounded-pill py-3 fw-bold">
                                <i class="bi bi-save me-2"></i> حفظ التعديلات
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
