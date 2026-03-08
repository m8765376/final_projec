<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'نظام إدارة المدارس') - {{ config('app.name') }}</title>
    <!-- Bootstrap RTL -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts - Arabic -->
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700;800&display=swap" rel="stylesheet">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <style>
        :root {
            --primary: #4f46e5;
            --primary-dark: #4338ca;
            --secondary: #7c3aed;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --sidebar-width: 280px;
            --sidebar-bg: #1e1b4b;
        }
        * { font-family: 'Tajawal', sans-serif; }
        body { background: #f1f5f9; min-height: 100vh; }

        /* Sidebar */
        .sidebar {
            position: fixed;
            top: 0;
            right: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: linear-gradient(180deg, var(--sidebar-bg) 0%, #312e81 100%);
            color: white;
            z-index: 1000;
            overflow-y: auto;
            transition: all 0.3s;
        }
        .sidebar .brand {
            padding: 1.5rem;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .sidebar .brand h4 { margin: 0; font-weight: 700; }
        .sidebar .brand small { opacity: 0.7; font-size: 0.8rem; }
        .sidebar .nav-item { border-bottom: 1px solid rgba(255,255,255,0.05); }
        .sidebar .nav-link {
            color: rgba(255,255,255,0.8);
            padding: 0.8rem 1.5rem;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: all 0.2s;
            font-size: 0.95rem;
        }
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            background: rgba(255,255,255,0.1);
            color: white;
            padding-right: 2rem;
        }
        .sidebar .nav-link i { width: 24px; text-align: center; }
        .sidebar .nav-section {
            padding: 0.8rem 1.5rem 0.3rem;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            opacity: 0.5;
        }

        /* Main Content */
        .main-content {
            margin-right: var(--sidebar-width);
            min-height: 100vh;
        }

        /* Top Navbar */
        .top-navbar {
            background: white;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .top-navbar .user-info { display: flex; align-items: center; gap: 10px; }
        .top-navbar .user-avatar {
            width: 40px; height: 40px; border-radius: 50%;
            background: var(--primary); color: white;
            display: flex; align-items: center; justify-content: center;
            font-weight: 700;
        }

        /* Content */
        .content-area { padding: 2rem; }

        /* Stat Cards */
        .stat-card {
            background: white;
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: 0 1px 3px rgba(0,0,0,0.08);
            transition: transform 0.2s;
        }
        .stat-card:hover { transform: translateY(-2px); }
        .stat-card .stat-icon {
            width: 50px; height: 50px; border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.3rem;
        }
        .stat-card .stat-value { font-size: 1.8rem; font-weight: 700; margin: 0.5rem 0 0; }
        .stat-card .stat-label { font-size: 0.85rem; color: #64748b; }

        /* Cards */
        .card { border: none; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.08); }
        .card-header { background: white; border-bottom: 1px solid #e2e8f0; border-radius: 12px 12px 0 0 !important; padding: 1rem 1.5rem; }

        /* Tables */
        .table th { background: #f8fafc; font-weight: 600; font-size: 0.85rem; color: #475569; }

        /* Buttons */
        .btn-primary { background: var(--primary); border-color: var(--primary); }
        .btn-primary:hover { background: var(--primary-dark); border-color: var(--primary-dark); }

        /* Badges */
        .badge-present { background: #dcfce7; color: #166534; }
        .badge-absent { background: #fef2f2; color: #991b1b; }
        .badge-late { background: #fef9c3; color: #854d0e; }
        .badge-excused { background: #dbeafe; color: #1e40af; }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar { transform: translateX(100%); }
            .sidebar.show { transform: translateX(0); }
            .main-content { margin-right: 0; }
        }

        /* Custom Scrollbar */
        .sidebar::-webkit-scrollbar { width: 4px; }
        .sidebar::-webkit-scrollbar-track { background: transparent; }
        .sidebar::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.2); border-radius: 4px; }

        /* Alert */
        .alert { border-radius: 10px; border: none; }
    </style>
    @stack('styles')
</head>
<body>
    <!-- Sidebar -->
    <nav class="sidebar" id="sidebar">
        <div class="brand">
            <h4><i class="fas fa-graduation-cap"></i> SchoolMS</h4>
            <small>نظام إدارة المدارس</small>
        </div>

        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link {{ request()->is('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                    <i class="fas fa-tachometer-alt"></i> لوحة التحكم
                </a>
            </li>

            @if(auth()->user()->user_type !== 'student' && auth()->user()->user_type !== 'parent')
            <li class="nav-section">إدارة الأكاديمية</li>
            <li class="nav-item">
                <a class="nav-link {{ request()->is('students*') ? 'active' : '' }}" href="{{ route('students.index') }}">
                    <i class="fas fa-user-graduate"></i> الطلاب
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->is('teachers*') ? 'active' : '' }}" href="{{ route('teachers.index') }}">
                    <i class="fas fa-chalkboard-teacher"></i> المدرسون
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->is('classes*') ? 'active' : '' }}" href="{{ route('classes.index') }}">
                    <i class="fas fa-school"></i> الفصول
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->is('subjects*') ? 'active' : '' }}" href="{{ route('subjects.index') }}">
                    <i class="fas fa-book"></i> المواد الدراسية
                </a>
            </li>
            @endif

            <li class="nav-section">الأنشطة الأكاديمية</li>
            <li class="nav-item">
                <a class="nav-link {{ request()->is('attendance*') ? 'active' : '' }}" href="{{ route('attendance.index') }}">
                    <i class="fas fa-clipboard-check"></i> الحضور والغياب
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->is('grades*') ? 'active' : '' }}" href="{{ route('grades.index') }}">
                    <i class="fas fa-chart-line"></i> الدرجات
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->is('assignments*') ? 'active' : '' }}" href="{{ route('assignments.index') }}">
                    <i class="fas fa-tasks"></i> الواجبات
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->is('exams*') ? 'active' : '' }}" href="{{ route('exams.index') }}">
                    <i class="fas fa-file-alt"></i> الامتحانات
                </a>
            </li>

            @if(auth()->user()->user_type !== 'student')
            <li class="nav-section">إدارية</li>
            <li class="nav-item">
                <a class="nav-link {{ request()->is('payments*') ? 'active' : '' }}" href="{{ route('payments.index') }}">
                    <i class="fas fa-money-bill-wave"></i> الرسوم والمدفوعات
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->is('honor*') ? 'active' : '' }}" href="{{ route('honor.index') }}">
                    <i class="fas fa-trophy"></i> تكريم الأوائل
                </a>
            </li>
            @endif

            <li class="nav-section">التواصل</li>
            <li class="nav-item">
                <a class="nav-link {{ request()->is('messages*') ? 'active' : '' }}" href="{{ route('messages.inbox') }}">
                    <i class="fas fa-envelope"></i> الرسائل
                    @php $unread = auth()->user()->unreadMessages()->count(); @endphp
                    @if($unread > 0)
                    <span class="badge bg-danger ms-auto">{{ $unread }}</span>
                    @endif
                </a>
            </li>

            @if(in_array(auth()->user()->user_type, ['super_admin', 'school_admin', 'branch_admin']))
            <li class="nav-section">تحليلات</li>
            <li class="nav-item">
                <a class="nav-link {{ request()->is('reports*') ? 'active' : '' }}" href="{{ route('reports.index') }}">
                    <i class="fas fa-chart-bar"></i> التقارير
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->is('ai*') ? 'active' : '' }}" href="{{ route('ai.index') }}">
                    <i class="fas fa-robot"></i> الذكاء الاصطناعي
                </a>
            </li>
            @endif
        </ul>
    </nav>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Navbar -->
        <div class="top-navbar">
            <div>
                <button class="btn btn-light d-md-none" onclick="document.getElementById('sidebar').classList.toggle('show')">
                    <i class="fas fa-bars"></i>
                </button>
                <span class="fw-bold">@yield('title', 'لوحة التحكم')</span>
            </div>
            <div class="user-info">
                <div class="dropdown">
                    <button class="btn btn-light dropdown-toggle" data-bs-toggle="dropdown">
                        <div class="user-avatar d-inline-flex">{{ mb_substr(auth()->user()->name, 0, 1) }}</div>
                        {{ auth()->user()->name }}
                    </button>
                    <ul class="dropdown-menu dropdown-menu-start">
                        <li><span class="dropdown-item-text text-muted">{{ auth()->user()->email }}</span></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button class="dropdown-item text-danger"><i class="fas fa-sign-out-alt"></i> تسجيل الخروج</button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Content -->
        <div class="content-area">
            @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif

            @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif

            @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif

            @yield('content')
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // CSRF token for AJAX
        document.addEventListener('DOMContentLoaded', function() {
            const token = document.querySelector('meta[name="csrf-token"]').content;
            window.csrfToken = token;
        });
    </script>
    @stack('scripts')
</body>
</html>
