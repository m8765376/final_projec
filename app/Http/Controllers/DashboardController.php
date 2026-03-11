<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\SchoolService;
use App\Services\AiService;
use App\Models\School;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\SchoolClass;
use App\Models\Attendance;
use App\Models\Payment;
use App\Models\AiInsight;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function __construct(
        private SchoolService $schoolService,
        private AiService $aiService,
    ) {}

    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->hasRole('super_admin')) {
            return $this->superAdminDashboard();
        }

        if ($user->hasRole('school_admin')) {
            return $this->schoolAdminDashboard($user);
        }

        if ($user->hasRole('branch_manager')) {
            return $this->branchManagerDashboard($user);
        }

        if ($user->hasRole('teacher')) {
            return $this->teacherDashboard($user);
        }

        if ($user->hasRole('student')) {
            return $this->studentDashboard($user);
        }

        if ($user->hasRole('parent')) {
            return $this->parentDashboard($user);
        }

        return view('dashboard.index');
    }

    private function superAdminDashboard()
    {
        $data = [
            'total_schools' => School::where('status', 'active')->count(),
            'total_students' => Student::where('status', 'active')->count(),
            'total_teachers' => Teacher::where('status', 'active')->count(),
            'total_revenue' => Payment::where('status', 'paid')->sum('paid_amount'),
            'recent_schools' => School::latest()->take(5)->get(),
            'monthly_revenue' => $this->getMonthlyRevenue(),
        ];

        return view('dashboard.super-admin', $data);
    }

    private function schoolAdminDashboard($user)
    {
        $schoolId = $user->school_id;
        $stats = $this->schoolService->getSchoolStats($user->school);

        $attendanceData = $this->getAttendanceChartData($schoolId);
        $insights = $this->aiService->getDashboardInsights($schoolId);

        $data = array_merge($stats, [
            'attendance_chart' => $attendanceData,
            'recent_payments' => Payment::where('school_id', $schoolId)->latest()->take(5)->get(),
            'ai_insights' => $insights,
            'school' => $user->school,
        ]);

        return view('dashboard.school-admin', $data);
    }

    private function branchManagerDashboard($user)
    {
        $branchId = $user->branch_id;
        $data = [
            'total_students' => Student::where('branch_id', $branchId)->where('status', 'active')->count(),
            'total_teachers' => Teacher::where('branch_id', $branchId)->where('status', 'active')->count(),
            'total_classes' => SchoolClass::where('branch_id', $branchId)->where('status', 'active')->count(),
            'branch' => $user->branch,
        ];

        return view('dashboard.branch-manager', $data);
    }

    private function teacherDashboard($user)
    {
        $teacher = $user->teacher;
        $data = [
            'teacher' => $teacher,
            'classes' => $teacher ? $teacher->classes()->with('students')->get() : collect(),
            'assignments' => $teacher ? $teacher->assignments()->latest()->take(5)->get() : collect(),
            'total_students' => $teacher ? $teacher->classes->sum(fn ($c) => $c->students->count()) : 0,
        ];

        return view('dashboard.teacher', $data);
    }

    private function studentDashboard($user)
    {
        $student = $user->student;
        $data = [
            'student' => $student,
            'grades' => $student ? $student->grades()->with('subject')->latest()->take(10)->get() : collect(),
            'attendance_rate' => $student ? $student->getAttendanceRate() : 0,
            'gpa' => $student ? $student->calculateGPA() : 0,
            'upcoming_exams' => $student && $student->class_id
                ? \App\Models\Exam::where('class_id', $student->class_id)
                    ->where('status', 'published')
                    ->where('start_time', '>', now())
                    ->take(5)->get()
                : collect(),
        ];

        return view('dashboard.student', $data);
    }

    private function parentDashboard($user)
    {
        $parent = $user->parentProfile;
        $children = $parent ? $parent->children()->with(['user', 'class'])->get() : collect();

        $data = [
            'parent' => $parent,
            'children' => $children,
        ];

        return view('dashboard.parent', $data);
    }

    private function getMonthlyRevenue(): array
    {
        $months = [];
        for ($i = 11; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $months[] = [
                'month' => $date->format('M Y'),
                'amount' => Payment::where('status', 'paid')
                    ->whereYear('paid_date', $date->year)
                    ->whereMonth('paid_date', $date->month)
                    ->sum('paid_amount'),
            ];
        }
        return $months;
    }

    private function getAttendanceChartData(int $schoolId): array
    {
        $days = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $dayAttendance = Attendance::where('school_id', $schoolId)
                ->where('date', $date->toDateString());

            $total = (clone $dayAttendance)->count();
            $present = (clone $dayAttendance)->whereIn('status', ['present', 'late'])->count();

            $days[] = [
                'date' => $date->format('D'),
                'rate' => $total > 0 ? round(($present / $total) * 100, 1) : 0,
            ];
        }
        return $days;
    }
}
