<!doctype html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'مساحات للتدريب') }} - @yield('title', 'الرئيسية')</title>
    <meta name="description" content="@yield('meta_description', 'مساحات للتدريب - منصة تدريبية متخصصة في تقديم أفضل الكورسات التعليمية والمهنية')">

    <!-- Bootstrap 5 RTL -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Custom App CSS -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    @yield('styles')
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">
                <img src="{{ asset('images/logo.png') }}"
                     alt="مساحات للتدريب"
                     style="height: 48px; width: 48px; object-fit: contain; border-radius: 50%; background: #fff; padding: 2px;">
                مساحات للتدريب
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain" aria-expanded="false" aria-label="القائمة">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarMain">
                <!-- Left Nav -->
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="{{ url('/') }}">
                            <i class="bi bi-house-fill me-1"></i> الرئيسية
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('courses*') ? 'active' : '' }}" href="{{ url('/') }}#courses">
                            <i class="bi bi-grid-fill me-1"></i> الكورسات
                        </a>
                    </li>
                    @auth('web')
                        <li class="nav-item">
                            <a class="nav-link fw-bold text-warning {{ request()->is('my-courses*') ? 'active' : '' }}" href="{{ route('student.dashboard') }}">
                                <i class="bi bi-journal-bookmark-fill me-1"></i> كورساتي
                            </a>
                        </li>
                    @endauth
                </ul>

                <!-- Right Nav -->
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-center gap-2">
                    @guest('web')
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">
                                <i class="bi bi-box-arrow-in-right me-1"></i> دخول الطلاب
                            </a>
                        </li>
                        @if (Route::has('register'))
                            <li class="nav-item">
                                <a class="btn btn-register" href="{{ route('register') }}">
                                    <i class="bi bi-person-plus-fill me-1"></i> سجّل مجاناً
                                </a>
                            </li>
                        @endif
                    @else
                        <!-- Notifications Bell Dropdown -->
                        @php
                            $user = Auth::guard('web')->user();
                            $unreadNotifications = $user->unreadNotifications;
                        @endphp
                        <li class="nav-item dropdown me-2">
                            <a class="nav-link position-relative text-white" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-bell-fill fs-5"></i>
                                @if($unreadNotifications->count() > 0)
                                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                        {{ $unreadNotifications->count() }}
                                    </span>
                                @endif
                            </a>
                            <ul class="dropdown-menu dropdown-menu-start shadow border-0 p-2" style="width: 320px; border-radius: 12px; max-height: 400px; overflow-y: auto;">
                                <li class="dropdown-header fw-bold border-bottom pb-2">الإشعارات والتنبيهات</li>
                                @forelse($unreadNotifications as $notification)
                                    <li>
                                        <form method="POST" action="{{ route('notifications.read', $notification->id) }}">
                                            @csrf
                                            <button type="submit" class="dropdown-item p-2 rounded text-wrap border-bottom">
                                                <div class="fw-bold text-primary small">{{ $notification->data['title'] ?? 'إشعار' }}</div>
                                                <div class="small text-dark mt-1">{{ $notification->data['message'] ?? '' }}</div>
                                                <div class="text-muted text-start mt-1" style="font-size: 0.7rem;">{{ $notification->created_at->diffForHumans() }}</div>
                                            </button>
                                        </form>
                                    </li>
                                @empty
                                    <li class="dropdown-item text-muted text-center py-3">لا توجد إشعارات جديدة</li>
                                @endforelse
                            </ul>
                        </li>

                        <!-- User Profile Dropdown -->
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#" role="button" data-bs-toggle="dropdown">
                                @if($user->avatar)
                                    <img src="{{ Storage::url($user->avatar) }}" alt="Avatar" class="rounded-circle" style="width:34px;height:34px;object-fit:cover;border:2px solid #fff;">
                                @else
                                    <span class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold"
                                        style="width:34px;height:34px;background:var(--secondary-color);font-size:0.85rem;">
                                        {{ mb_substr($user->full_name, 0, 1) }}
                                    </span>
                                @endif
                                {{ $user->full_name }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-start shadow border-0" style="border-radius:12px;">
                                <li>
                                    <a class="dropdown-item" href="{{ route('student.profile.edit') }}">
                                        <i class="bi bi-person-gear me-2"></i> الملف الشخصي والصورة
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger">
                                            <i class="bi bi-box-arrow-right me-2"></i> تسجيل الخروج
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        @if (session('success'))
            <div class="container mt-3">
                <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-sm" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        @endif
        @if (session('error'))
            <div class="container mt-3">
                <div class="alert alert-danger alert-dismissible fade show rounded-4 border-0 shadow-sm" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="site-footer">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <div class="footer-brand mb-2">
                        📚 مساحات للتدريب
                    </div>
                    <p class="mb-0">منصة تدريبية متخصصة في تقديم أفضل الكورسات التعليمية والمهنية.</p>
                </div>
                <div class="col-md-6 text-md-end mt-3 mt-md-0">
                    <div class="d-flex gap-3 justify-content-md-end align-items-center">
                        <a href="{{ url('/') }}" class="text-white-50 small">الرئيسية</a>
                        <a href="{{ url('/') }}#courses" class="text-white-50 small">الكورسات</a>
                        <a href="{{ route('teacher.login') }}" class="btn btn-sm btn-outline-light rounded-pill px-3">
                            <i class="bi bi-person-workspace me-1"></i> دخول المدربين
                        </a>
                    </div>
                </div>
            </div>
            <div class="footer-bottom text-center mt-3">
                جميع الحقوق محفوظة © {{ date('Y') }} مساحات للتدريب
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
</body>
</html>
