<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Teacher;
use App\Models\SchoolClass;
use App\Models\Payment;
use App\Models\Attendance;
use App\Models\Announcement;
use App\Models\Assignment;
use App\Models\Exam;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        switch ($user->user_type) {
            case 'super_admin':
                return $this->superAdminDashboard();
            case 'school_admin':
                return $this->schoolAdminDashboard();
            case 'branch_admin':
                return $this->branchAdminDashboard();
            case 'teacher':
                return $this->teacherDashboard();
            case 'student':
                return $this->studentDashboard();
            case 'parent':
                return $this->parentDashboard();
            default:
                return redirect('/login');
        }
    }

    private function superAdminDashboard()
    {
        $data = [
            'totalSchools' => \App\Models\School::count(),
            'totalStudents' => Student::count(),
            'totalTeachers' => Teacher::count(),
            'totalRevenue' => Payment::where('status', 'paid')->sum('paid_amount'),
            'recentSchools' => \App\Models\School::latest()->take(5)->get(),
            'monthlyRevenue' => Payment::where('status', 'paid')
                ->whereYear('paid_date', date('Y'))
                ->selectRaw('MONTH(paid_date) as month, SUM(paid_amount) as total')
                ->groupBy('month')
                ->pluck('total', 'month')
                ->toArray(),
        ];

        return view('dashboard.super-admin', $data);
    }

    private function schoolAdminDashboard()
    {
        $schoolId = Auth::user()->school_id;

        $data = [
            'totalStudents' => Student::where('school_id', $schoolId)->where('status', 'active')->count(),
            'totalTeachers' => Teacher::where('school_id', $schoolId)->where('status', 'active')->count(),
            'totalClasses' => SchoolClass::where('school_id', $schoolId)->where('is_active', true)->count(),
            'totalRevenue' => Payment::where('school_id', $schoolId)->where('status', 'paid')->sum('paid_amount'),
            'pendingPayments' => Payment::where('school_id', $schoolId)->where('status', 'pending')->sum('balance'),
            'todayAttendance' => $this->getTodayAttendanceStats($schoolId),
            'recentAnnouncements' => Announcement::where('school_id', $schoolId)->latest()->take(5)->get(),
            'upcomingExams' => Exam::where('school_id', $schoolId)->where('start_time', '>', now())->orderBy('start_time')->take(5)->get(),
            'monthlyAttendance' => $this->getMonthlyAttendance($schoolId),
            'gradeDistribution' => $this->getGradeDistribution($schoolId),
        ];

        return view('dashboard.school-admin', $data);
    }

    private function branchAdminDashboard()
    {
        $user = Auth::user();
        $schoolId = $user->school_id;
        $branchId = $user->branch_id;

        $data = [
            'totalStudents' => Student::where('school_id', $schoolId)->where('branch_id', $branchId)->where('status', 'active')->count(),
            'totalTeachers' => Teacher::where('school_id', $schoolId)->where('branch_id', $branchId)->where('status', 'active')->count(),
            'totalClasses' => SchoolClass::where('school_id', $schoolId)->where('branch_id', $branchId)->where('is_active', true)->count(),
            'todayAttendance' => $this->getTodayAttendanceStats($schoolId, $branchId),
            'recentAnnouncements' => Announcement::where('school_id', $schoolId)->latest()->take(5)->get(),
        ];

        return view('dashboard.branch-admin', $data);
    }

    private function teacherDashboard()
    {
        $user = Auth::user();

        $data = [
            'myClasses' => SchoolClass::where('teacher_id', $user->id)->with('students')->get(),
            'totalStudents' => Student::whereIn('class_id', SchoolClass::where('teacher_id', $user->id)->pluck('id'))->count(),
            'pendingAssignments' => Assignment::where('teacher_id', $user->id)->where('status', 'published')->count(),
            'upcomingExams' => Exam::where('teacher_id', $user->id)->where('start_time', '>', now())->orderBy('start_time')->take(5)->get(),
            'recentSubmissions' => \App\Models\AssignmentSubmission::whereIn('assignment_id',
                Assignment::where('teacher_id', $user->id)->pluck('id')
            )->where('status', 'submitted')->latest()->take(10)->get(),
            'announcements' => Announcement::where('school_id', $user->school_id)->where('is_published', true)->latest()->take(5)->get(),
        ];

        return view('dashboard.teacher', $data);
    }

    private function studentDashboard()
    {
        $user = Auth::user();
        $student = $user->student;

        $data = [
            'student' => $student,
            'attendanceRate' => $student ? $student->getAttendanceRate() : 0,
            'averageScore' => $student ? $student->getAverageScore() : 0,
            'pendingAssignments' => $student ? Assignment::where('class_id', $student->class_id)
                ->where('status', 'published')
                ->where('due_date', '>', now())
                ->whereDoesntHave('submissions', fn($q) => $q->where('student_id', $student->id))
                ->count() : 0,
            'upcomingExams' => $student ? Exam::where('class_id', $student->class_id)
                ->where('is_published', true)
                ->where('start_time', '>', now())
                ->orderBy('start_time')
                ->take(5)->get() : collect(),
            'recentGrades' => $student ? $student->grades()->with('subject')->latest()->take(5)->get() : collect(),
            'announcements' => Announcement::where('school_id', $user->school_id)->where('is_published', true)->latest()->take(5)->get(),
        ];

        return view('dashboard.student', $data);
    }

    private function parentDashboard()
    {
        $user = Auth::user();

        $data = [
            'children' => collect(),
            'announcements' => Announcement::where('school_id', $user->school_id)->where('is_published', true)->latest()->take(5)->get(),
        ];

        if ($user->parentProfile) {
            $data['children'] = $user->parentProfile->students()->with(['user', 'class_', 'grades', 'attendances'])->get();
        }

        return view('dashboard.parent', $data);
    }

    private function getTodayAttendanceStats($schoolId, $branchId = null)
    {
        $query = Attendance::where('school_id', $schoolId)->whereDate('date', today());

        if ($branchId) {
            $studentIds = Student::where('branch_id', $branchId)->pluck('id');
            $query->whereIn('student_id', $studentIds);
        }

        return [
            'present' => (clone $query)->where('status', 'present')->count(),
            'absent' => (clone $query)->where('status', 'absent')->count(),
            'late' => (clone $query)->where('status', 'late')->count(),
            'excused' => (clone $query)->where('status', 'excused')->count(),
        ];
    }

    private function getMonthlyAttendance($schoolId)
    {
        return Attendance::where('school_id', $schoolId)
            ->whereYear('date', date('Y'))
            ->selectRaw('MONTH(date) as month, status, COUNT(*) as count')
            ->groupBy('month', 'status')
            ->get()
            ->groupBy('month')
            ->toArray();
    }

    private function getGradeDistribution($schoolId)
    {
        return DB::table('grades')
            ->where('school_id', $schoolId)
            ->selectRaw('grade_letter, COUNT(*) as count')
            ->groupBy('grade_letter')
            ->pluck('count', 'grade_letter')
            ->toArray();
    }
}
