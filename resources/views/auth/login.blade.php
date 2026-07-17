@extends('layouts.app')

@section('title', 'تسجيل الدخول')

@section('content')
<div class="container py-5" style="min-height: 75vh; display: flex; align-items: center;">
    <div class="row justify-content-center w-100">
        <div class="col-md-5 col-lg-4">
            <div class="card auth-card">
                <div class="auth-header">
                    <div style="font-size: 2.5rem; margin-bottom: 0.75rem;">🔐</div>
                    <h4 class="fw-bold mb-1">مرحباً بعودتك!</h4>
                    <p class="mb-0 small" style="opacity: 0.8">سجّل دخولك للوصول إلى كورساتك</p>
                </div>
                <div class="card-body p-4">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}">
                        @csrf
                        <div class="mb-3">
                            <label for="phone" class="form-label">رقم الهاتف</label>
                            <div class="input-group">
                                <span class="input-group-text" style="border-radius: 0 10px 10px 0; border-color: #e2e8f0;">
                                    <i class="bi bi-phone text-muted"></i>
                                </span>
                                <input id="phone"
                                       type="text"
                                       class="form-control @error('phone') is-invalid @enderror"
                                       name="phone"
                                       value="{{ old('phone') }}"
                                       placeholder="09xxxxxxxx"
                                       required
                                       autofocus
                                       style="border-radius: 10px 0 0 10px;">
                            </div>
                            @error('phone')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="password" class="form-label">كلمة المرور</label>
                            <div class="input-group">
                                <span class="input-group-text" style="border-radius: 0 10px 10px 0; border-color: #e2e8f0;">
                                    <i class="bi bi-lock text-muted"></i>
                                </span>
                                <input id="password"
                                       type="password"
                                       class="form-control @error('password') is-invalid @enderror"
                                       name="password"
                                       required
                                       placeholder="••••••••"
                                       style="border-radius: 10px 0 0 10px;">
                            </div>
                            @error('password')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-grid mb-3">
                            <button type="submit" class="btn btn-primary py-3">
                                <i class="bi bi-box-arrow-in-right me-2"></i> تسجيل الدخول
                            </button>
                        </div>

                        <div class="text-center">
                            <span class="text-muted small">ليس لديك حساب؟ </span>
                            <a href="{{ route('register') }}" class="fw-bold" style="color: var(--secondary-dark);">
                                سجّل الآن مجاناً
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
