<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduManager - School Management Platform</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body class="bg-gradient-to-br from-blue-50 via-white to-indigo-50 min-h-screen">
    <!-- Navigation -->
    <nav class="bg-white/80 backdrop-blur-md border-b border-gray-100 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <div class="flex items-center space-x-2">
                    <div class="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center">
                        <i class="fas fa-graduation-cap text-white"></i>
                    </div>
                    <span class="text-xl font-bold text-gray-900">EduManager</span>
                </div>
                <div class="flex items-center space-x-4">
                    @auth
                        <a href="{{ route('dashboard') }}" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition font-medium">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition font-medium">
                            Login
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <div class="text-center">
            <span class="inline-block px-4 py-1 bg-blue-100 text-blue-700 rounded-full text-sm font-medium mb-6">
                Multi-School Management Platform
            </span>
            <h1 class="text-5xl md:text-6xl font-bold text-gray-900 mb-6 leading-tight">
                Manage Your Schools<br>
                <span class="text-blue-600">Smarter & Faster</span>
            </h1>
            <p class="text-xl text-gray-600 max-w-2xl mx-auto mb-10">
                A comprehensive platform to manage multiple schools, branches, students, teachers, grades, attendance, and more -- all in one place.
            </p>
            <div class="flex flex-col sm:flex-row justify-center gap-4">
                <a href="{{ route('login') }}" class="bg-blue-600 text-white px-8 py-3 rounded-xl hover:bg-blue-700 transition font-medium text-lg shadow-lg shadow-blue-200">
                    <i class="fas fa-arrow-right mr-2"></i> Get Started
                </a>
            </div>
        </div>
    </section>

    <!-- Features -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="text-center mb-16">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">Everything You Need</h2>
            <p class="text-gray-600 text-lg">Powerful features to manage every aspect of your educational institution</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @php
            $features = [
                ['icon' => 'fa-school', 'color' => 'blue', 'title' => 'Multi-School', 'desc' => 'Manage multiple schools and branches from a single dashboard'],
                ['icon' => 'fa-user-graduate', 'color' => 'green', 'title' => 'Student Management', 'desc' => 'Complete student profiles, enrollment, and tracking'],
                ['icon' => 'fa-chalkboard-teacher', 'color' => 'purple', 'title' => 'Teacher Management', 'desc' => 'Manage teachers, subjects, and class assignments'],
                ['icon' => 'fa-clipboard-check', 'color' => 'orange', 'title' => 'Attendance', 'desc' => 'QR-based attendance with real-time tracking'],
                ['icon' => 'fa-chart-bar', 'color' => 'red', 'title' => 'Grades & Reports', 'desc' => 'Complete grading system with analytics'],
                ['icon' => 'fa-file-alt', 'color' => 'indigo', 'title' => 'Online Exams', 'desc' => 'Create exams with auto-grading support'],
                ['icon' => 'fa-credit-card', 'color' => 'teal', 'title' => 'Fee Management', 'desc' => 'Invoice generation and payment tracking'],
                ['icon' => 'fa-brain', 'color' => 'pink', 'title' => 'AI Insights', 'desc' => 'AI-powered student performance analysis'],
            ];
            @endphp

            @foreach($features as $feature)
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition">
                <div class="w-12 h-12 bg-{{ $feature['color'] }}-100 rounded-xl flex items-center justify-center mb-4">
                    <i class="fas {{ $feature['icon'] }} text-{{ $feature['color'] }}-600 text-xl"></i>
                </div>
                <h3 class="font-semibold text-gray-900 mb-2">{{ $feature['title'] }}</h3>
                <p class="text-sm text-gray-600">{{ $feature['desc'] }}</p>
            </div>
            @endforeach
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-white border-t border-gray-100 py-8 mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-gray-500 text-sm">
            &copy; {{ date('Y') }} EduManager. School Management Platform. All rights reserved.
        </div>
    </footer>
</body>
</html>
