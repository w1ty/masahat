@extends('layouts.app')

@section('title', 'إنشاء حساب جديد')

@section('content')
<div class="container py-5" style="min-height: 75vh; display: flex; align-items: center;">
    <div class="row justify-content-center w-100">
        <div class="col-md-7 col-lg-6">
            <div class="card auth-card">
                <div class="auth-header">
                    <div style="font-size: 2.5rem; margin-bottom: 0.75rem;">🎓</div>
                    <h4 class="fw-bold mb-1">انضم إلى مساحات للتدريب</h4>
                    <p class="mb-0 small" style="opacity: 0.8">أنشئ حسابك وابدأ رحلتك التعليمية اليوم</p>
                </div>
                <div class="card-body p-4">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                            <strong>يرجى تصحيح الأخطاء التالية:</strong>
                            <ul class="mb-0 mt-2 ps-3">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        <div class="row g-3">
                            {{-- Full Name --}}
                            <div class="col-12">
                                <label for="full_name" class="form-label">
                                    الاسم الرباعي <span class="text-danger">*</span>
                                </label>
                                <input id="full_name"
                                       type="text"
                                       class="form-control @error('full_name') is-invalid @enderror"
                                       name="full_name"
                                       value="{{ old('full_name') }}"
                                       placeholder="مثال: محمد علي أحمد خليل"
                                       required autofocus>
                                @error('full_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Phone --}}
                            <div class="col-md-6">
                                <label for="phone" class="form-label">
                                    رقم الهاتف <span class="text-danger">*</span>
                                </label>
                                <input id="phone"
                                       type="text"
                                       class="form-control @error('phone') is-invalid @enderror"
                                       name="phone"
                                       value="{{ old('phone') }}"
                                       placeholder="09xxxxxxxx"
                                       required>
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @else
                                    <div class="form-text">يقبل: 09xxxxxxxx أو +218xxxxxxxxx</div>
                                @enderror
                            </div>

                            {{-- Email --}}
                            <div class="col-md-6">
                                <label for="email" class="form-label">البريد الإلكتروني</label>
                                <input id="email"
                                       type="email"
                                       class="form-control @error('email') is-invalid @enderror"
                                       name="email"
                                       value="{{ old('email') }}"
                                       placeholder="example@email.com">
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Gender --}}
                            <div class="col-md-6">
                                <label for="gender" class="form-label">
                                    الجنس <span class="text-danger">*</span>
                                </label>
                                <select id="gender"
                                        class="form-select @error('gender') is-invalid @enderror"
                                        name="gender" required>
                                    <option value="" selected>-- اختر --</option>
                                    <option value="ذكر" {{ old('gender') == 'ذكر' ? 'selected' : '' }}>ذكر</option>
                                    <option value="أنثى" {{ old('gender') == 'أنثى' ? 'selected' : '' }}>أنثى</option>
                                </select>
                                @error('gender')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Date of Birth --}}
                            <div class="col-md-6">
                                <label for="dob" class="form-label">
                                    تاريخ الميلاد <span class="text-danger">*</span>
                                </label>
                                <input id="dob"
                                       type="date"
                                       class="form-control @error('dob') is-invalid @enderror"
                                       name="dob"
                                       value="{{ old('dob') }}"
                                       required>
                                @error('dob')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Address --}}
                            <div class="col-12">
                                <label for="address" class="form-label">
                                    العنوان <span class="text-danger">*</span>
                                </label>
                                <input id="address"
                                       type="text"
                                       class="form-control @error('address') is-invalid @enderror"
                                       name="address"
                                       value="{{ old('address') }}"
                                       placeholder="مثال: بنغازي، طريق النهر"
                                       required>
                                @error('address')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Password --}}
                            <div class="col-md-6">
                                <label for="password" class="form-label">
                                    كلمة المرور <span class="text-danger">*</span>
                                </label>
                                <input id="password"
                                       type="password"
                                       class="form-control @error('password') is-invalid @enderror"
                                       name="password"
                                       placeholder="••••••••"
                                       required>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Confirm Password --}}
                            <div class="col-md-6">
                                <label for="password_confirmation" class="form-label">
                                    تأكيد كلمة المرور <span class="text-danger">*</span>
                                </label>
                                <input id="password_confirmation"
                                       type="password"
                                       class="form-control"
                                       name="password_confirmation"
                                       placeholder="••••••••"
                                       required>
                            </div>

                            {{-- Submit --}}
                            <div class="col-12 mt-2">
                                <div class="d-grid">
                                    <button type="submit" class="btn btn-primary py-3">
                                        <i class="bi bi-person-check-fill me-2"></i> إنشاء الحساب
                                    </button>
                                </div>
                            </div>

                            <div class="col-12 text-center">
                                <span class="text-muted small">لديك حساب بالفعل؟ </span>
                                <a href="{{ route('login') }}" class="fw-bold" style="color: var(--secondary-dark);">
                                    تسجيل الدخول
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
