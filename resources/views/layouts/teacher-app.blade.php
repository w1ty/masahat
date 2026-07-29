<!doctype html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>بوابة المدربين - @yield('title', 'لوحة التحكم')</title>

    <!-- Bootstrap 5 RTL -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Custom App CSS -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body style="background: #f8fafc;">

    <!-- Teacher Navbar -->
    <nav class="navbar navbar-expand-lg sticky-top" style="background: linear-gradient(135deg, #10b981, #059669) !important;">
        <div class="container">
            <a class="navbar-brand text-white fw-bold d-flex align-items-center gap-2" href="{{ route('teacher.dashboard') }}">
                <img src="{{ asset('images/logo.png') }}"
                     alt="مساحات للتدريب"
                     style="height: 40px; width: 40px; object-fit: contain; border-radius: 50%; background: #fff; padding: 2px;">
                <span>مساحات - بوابة المدربين</span>
            </a>

            <button class="navbar-toggler border-white text-white" type="button" data-bs-toggle="collapse" data-bs-target="#teacherNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="teacherNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link text-white fw-semibold {{ request()->is('teacher/dashboard') ? 'active bg-white bg-opacity-25' : '' }}" href="{{ route('teacher.dashboard') }}" style="border-radius: 8px;">
                            <i class="bi bi-speedometer2 me-1"></i> لوحة التحكم
                        </a>
                    </li>
                </ul>

                <ul class="navbar-nav ms-auto align-items-center gap-3">
                    <li class="nav-item text-white">
                        <i class="bi bi-person-circle me-1"></i> أ. {{ Auth::guard('trainer')->user()->full_name }}
                    </li>
                    <li class="nav-item">
                        <form method="POST" action="{{ route('teacher.logout') }}">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline-light rounded-pill px-3">
                                <i class="bi bi-box-arrow-right me-1"></i> خروج
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="py-4">
        <div class="container">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-4 mb-4" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-4 mb-4" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
</body>
</html>
