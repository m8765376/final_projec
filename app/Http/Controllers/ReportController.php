<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\SchoolClass;
use App\Models\Attendance;
use App\Models\Grade;
use App\Models\Payment;
use App\Models\Branch;
use App\Services\AttendanceService;
use App\Services\GradeService;
use App\Services\PaymentService;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function __construct(
        private AttendanceService $attendanceService,
        private GradeService $gradeService,
        private PaymentService $paymentService,
    ) {}

    public function index()
    {
        return view('reports.index');
    }

    public function attendance(Request $request)
    {
        $schoolId = $request->user()->school_id;
        $classes = SchoolClass::where('school_id', $schoolId)->where('status', 'active')->get();

        $chartData = [];
        $classId = $request->class_id;
        $startDate = $request->start_date ?? Carbon::now()->startOfMonth()->toDateString();
        $endDate = $request->end_date ?? Carbon::now()->toDateString();

        if ($classId) {
            $stats = $this->attendanceService->getAttendanceStats($classId, $startDate, $endDate);

            // Daily breakdown
            $current = Carbon::parse($startDate);
            $end = Carbon::parse($endDate);

            while ($current <= $end) {
                $dayStats = Attendance::where('class_id', $classId)
                    ->where('date', $current->toDateString());
                $total = (clone $dayStats)->count();
                $present = (clone $dayStats)->whereIn('status', ['present', 'late'])->count();

                $chartData[] = [
                    'date' => $current->format('M d'),
                    'rate' => $total > 0 ? round(($present / $total) * 100, 1) : 0,
                    'present' => $present,
                    'absent' => $total - $present,
                ];
                $current->addDay();
            }
        } else {
            $stats = null;
        }

        return view('reports.attendance', compact('classes', 'stats', 'chartData', 'classId', 'startDate', 'endDate'));
    }

    public function grades(Request $request)
    {
        $schoolId = $request->user()->school_id;
        $classes = SchoolClass::where('school_id', $schoolId)->where('status', 'active')->get();

        $chartData = [];
        $classId = $request->class_id;

        if ($classId) {
            $gradeDistribution = Grade::where('class_id', $classId)
                ->selectRaw('
                    SUM(CASE WHEN (score/max_score*100) >= 90 THEN 1 ELSE 0 END) as excellent,
                    SUM(CASE WHEN (score/max_score*100) >= 75 AND (score/max_score*100) < 90 THEN 1 ELSE 0 END) as good,
                    SUM(CASE WHEN (score/max_score*100) >= 60 AND (score/max_score*100) < 75 THEN 1 ELSE 0 END) as average,
                    SUM(CASE WHEN (score/max_score*100) < 60 THEN 1 ELSE 0 END) as below_average,
                    COUNT(*) as total
                ')
                ->first();

            $chartData = [
                'distribution' => $gradeDistribution,
            ];
        }

        return view('reports.grades', compact('classes', 'chartData', 'classId'));
    }

    public function students(Request $request)
    {
        $schoolId = $request->user()->school_id;

        $totalStudents = Student::where('school_id', $schoolId)->count();
        $activeStudents = Student::where('school_id', $schoolId)->where('status', 'active')->count();
        $genderDistribution = Student::where('school_id', $schoolId)
            ->selectRaw('gender, COUNT(*) as count')
            ->groupBy('gender')
            ->pluck('count', 'gender')
            ->toArray();

        $classDistribution = SchoolClass::where('school_id', $schoolId)
            ->withCount('students')
            ->get()
            ->map(fn ($c) => ['name' => $c->name, 'count' => $c->students_count]);

        return view('reports.students', compact('totalStudents', 'activeStudents', 'genderDistribution', 'classDistribution'));
    }

    public function branches(Request $request)
    {
        $schoolId = $request->user()->school_id;

        $branches = Branch::where('school_id', $schoolId)
            ->withCount(['students', 'teachers', 'classes'])
            ->get();

        return view('reports.branches', compact('branches'));
    }
}
