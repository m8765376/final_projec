<!-- Mobile Overlay -->
<div x-show="mobileSidebarOpen" @click="mobileSidebarOpen = false"
     class="fixed inset-0 z-20 bg-black bg-opacity-50 lg:hidden" x-cloak></div>

<!-- Sidebar -->
<aside :class="{ 'translate-x-0': mobileSidebarOpen, '-translate-x-full lg:translate-x-0': !mobileSidebarOpen, 'w-64': sidebarOpen, 'w-20': !sidebarOpen }"
       class="fixed lg:relative inset-y-0 left-0 z-30 bg-white border-r border-gray-200 transition-all duration-300 flex flex-col shadow-sm">

    <!-- Logo -->
    <div class="flex items-center justify-between h-16 px-4 border-b border-gray-200">
        <a href="{{ route('dashboard') }}" class="flex items-center space-x-2">
            <div class="w-8 h-8 bg-primary-600 rounded-lg flex items-center justify-center">
                <i class="fas fa-graduation-cap text-white text-sm"></i>
            </div>
            <span x-show="sidebarOpen" class="font-bold text-gray-800 text-lg">EduManager</span>
        </a>
        <button @click="sidebarOpen = !sidebarOpen" class="hidden lg:block text-gray-500 hover:text-gray-700">
            <i class="fas fa-bars"></i>
        </button>
    </div>

    <!-- Navigation -->
    <nav class="flex-1 overflow-y-auto py-4">
        <div class="px-3 space-y-1">
            <!-- Dashboard -->
            <a href="{{ route('dashboard') }}"
               class="sidebar-link flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition-colors {{ request()->routeIs('dashboard') ? 'active' : 'text-gray-600' }}">
                <i class="fas fa-th-large w-5 text-center mr-3"></i>
                <span x-show="sidebarOpen">Dashboard</span>
            </a>

            @role('super_admin')
            <!-- Schools -->
            <a href="{{ route('schools.index') }}"
               class="sidebar-link flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition-colors {{ request()->routeIs('schools.*') ? 'active' : 'text-gray-600' }}">
                <i class="fas fa-school w-5 text-center mr-3"></i>
                <span x-show="sidebarOpen">Schools</span>
            </a>
            @endrole

            @if(auth()->user()->hasAnyRole(['super_admin', 'school_admin']))
            <!-- Branches -->
            <a href="{{ route('branches.index') }}"
               class="sidebar-link flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition-colors {{ request()->routeIs('branches.*') ? 'active' : 'text-gray-600' }}">
                <i class="fas fa-code-branch w-5 text-center mr-3"></i>
                <span x-show="sidebarOpen">Branches</span>
            </a>
            @endif

            @if(auth()->user()->hasAnyRole(['super_admin', 'school_admin', 'branch_manager', 'teacher']))
            <div x-show="sidebarOpen" class="pt-4 pb-2 px-3">
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Academic</p>
            </div>

            <!-- Students -->
            <a href="{{ route('students.index') }}"
               class="sidebar-link flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition-colors {{ request()->routeIs('students.*') ? 'active' : 'text-gray-600' }}">
                <i class="fas fa-user-graduate w-5 text-center mr-3"></i>
                <span x-show="sidebarOpen">Students</span>
            </a>

            <!-- Teachers -->
            @if(auth()->user()->hasAnyRole(['super_admin', 'school_admin', 'branch_manager']))
            <a href="{{ route('teachers.index') }}"
               class="sidebar-link flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition-colors {{ request()->routeIs('teachers.*') ? 'active' : 'text-gray-600' }}">
                <i class="fas fa-chalkboard-teacher w-5 text-center mr-3"></i>
                <span x-show="sidebarOpen">Teachers</span>
            </a>

            <!-- Classes -->
            <a href="{{ route('classes.index') }}"
               class="sidebar-link flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition-colors {{ request()->routeIs('classes.*') ? 'active' : 'text-gray-600' }}">
                <i class="fas fa-door-open w-5 text-center mr-3"></i>
                <span x-show="sidebarOpen">Classes</span>
            </a>

            <!-- Subjects -->
            <a href="{{ route('subjects.index') }}"
               class="sidebar-link flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition-colors {{ request()->routeIs('subjects.*') ? 'active' : 'text-gray-600' }}">
                <i class="fas fa-book w-5 text-center mr-3"></i>
                <span x-show="sidebarOpen">Subjects</span>
            </a>
            @endif
            @endif

            <div x-show="sidebarOpen" class="pt-4 pb-2 px-3">
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Activities</p>
            </div>

            <!-- Attendance -->
            <a href="{{ route('attendance.index') }}"
               class="sidebar-link flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition-colors {{ request()->routeIs('attendance.*') ? 'active' : 'text-gray-600' }}">
                <i class="fas fa-clipboard-check w-5 text-center mr-3"></i>
                <span x-show="sidebarOpen">Attendance</span>
            </a>

            <!-- Grades -->
            <a href="{{ route('grades.index') }}"
               class="sidebar-link flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition-colors {{ request()->routeIs('grades.*') ? 'active' : 'text-gray-600' }}">
                <i class="fas fa-chart-bar w-5 text-center mr-3"></i>
                <span x-show="sidebarOpen">Grades</span>
            </a>

            <!-- Assignments -->
            <a href="{{ route('assignments.index') }}"
               class="sidebar-link flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition-colors {{ request()->routeIs('assignments.*') ? 'active' : 'text-gray-600' }}">
                <i class="fas fa-tasks w-5 text-center mr-3"></i>
                <span x-show="sidebarOpen">Assignments</span>
            </a>

            <!-- Exams -->
            <a href="{{ route('exams.index') }}"
               class="sidebar-link flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition-colors {{ request()->routeIs('exams.*') ? 'active' : 'text-gray-600' }}">
                <i class="fas fa-file-alt w-5 text-center mr-3"></i>
                <span x-show="sidebarOpen">Exams</span>
            </a>

            <div x-show="sidebarOpen" class="pt-4 pb-2 px-3">
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Management</p>
            </div>

            @if(auth()->user()->hasAnyRole(['super_admin', 'school_admin', 'branch_manager']))
            <!-- Payments -->
            <a href="{{ route('payments.index') }}"
               class="sidebar-link flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition-colors {{ request()->routeIs('payments.*') ? 'active' : 'text-gray-600' }}">
                <i class="fas fa-credit-card w-5 text-center mr-3"></i>
                <span x-show="sidebarOpen">Payments</span>
            </a>
            @endif

            <!-- Messages -->
            <a href="{{ route('messages.index') }}"
               class="sidebar-link flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition-colors {{ request()->routeIs('messages.*') ? 'active' : 'text-gray-600' }}">
                <i class="fas fa-envelope w-5 text-center mr-3"></i>
                <span x-show="sidebarOpen">Messages</span>
            </a>

            <!-- Honor Roll -->
            <a href="{{ route('honor.index') }}"
               class="sidebar-link flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition-colors {{ request()->routeIs('honor.*') ? 'active' : 'text-gray-600' }}">
                <i class="fas fa-trophy w-5 text-center mr-3"></i>
                <span x-show="sidebarOpen">Honor Roll</span>
            </a>

            @if(auth()->user()->hasAnyRole(['super_admin', 'school_admin', 'branch_manager']))
            <div x-show="sidebarOpen" class="pt-4 pb-2 px-3">
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Analytics</p>
            </div>

            <!-- Reports -->
            <a href="{{ route('reports.index') }}"
               class="sidebar-link flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition-colors {{ request()->routeIs('reports.*') ? 'active' : 'text-gray-600' }}">
                <i class="fas fa-chart-pie w-5 text-center mr-3"></i>
                <span x-show="sidebarOpen">Reports</span>
            </a>

            <!-- AI Insights -->
            <a href="{{ route('ai.index') }}"
               class="sidebar-link flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition-colors {{ request()->routeIs('ai.*') ? 'active' : 'text-gray-600' }}">
                <i class="fas fa-brain w-5 text-center mr-3"></i>
                <span x-show="sidebarOpen">AI Assistant</span>
            </a>
            @endif
        </div>
    </nav>

    <!-- User Info -->
    <div class="border-t border-gray-200 p-4">
        <div class="flex items-center space-x-3" x-show="sidebarOpen">
            <div class="w-8 h-8 rounded-full bg-primary-100 flex items-center justify-center">
                <span class="text-primary-600 font-medium text-sm">{{ substr(auth()->user()->name ?? 'U', 0, 1) }}</span>
            </div>
            <div class="flex-1 min-w-0">
                <p class="text-sm font-medium text-gray-700 truncate">{{ auth()->user()->name ?? 'User' }}</p>
                <p class="text-xs text-gray-500 truncate">{{ auth()->user()->roles->first()?->name ?? 'User' }}</p>
            </div>
        </div>
    </div>
</aside>
