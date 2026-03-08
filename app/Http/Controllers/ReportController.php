<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Teacher;
use App\Models\SchoolClass;
use App\Models\Payment;
use App\Models\Attendance;
use App\Models\Grade;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        return view('reports.index');
    }

    public function attendance(Request $request)
    {
        $schoolId = $this->getSchoolId();
        $classes = SchoolClass::where('school_id', $schoolId)->where('is_active', true)->get();
        $data = [];

        if ($request->filled('class_id') && $request->filled('month')) {
            $data = Attendance::where('school_id', $schoolId)
                ->where('class_id', $request->class_id)
                ->whereMonth('date', $request->month)
                ->whereYear('date', $request->year ?? date('Y'))
                ->selectRaw('status, COUNT(*) as count')
                ->groupBy('status')
                ->pluck('count', 'status')
                ->toArray();
        }

        return view('reports.attendance', compact('classes', 'data'));
    }

    public function grades(Request $request)
    {
        $schoolId = $this->getSchoolId();
        $classes = SchoolClass::where('school_id', $schoolId)->where('is_active', true)->get();
        $data = [];

        if ($request->filled('class_id')) {
            $data = Grade::where('school_id', $schoolId)
                ->where('class_id', $request->class_id)
                ->selectRaw('grade_letter, COUNT(*) as count')
                ->groupBy('grade_letter')
                ->pluck('count', 'grade_letter')
                ->toArray();
        }

        return view('reports.grades', compact('classes', 'data'));
    }

    public function financial(Request $request)
    {
        $schoolId = $this->getSchoolId();

        $data = [
            'monthlyRevenue' => Payment::where('school_id', $schoolId)
                ->where('status', 'paid')
                ->whereYear('paid_date', $request->year ?? date('Y'))
                ->selectRaw('MONTH(paid_date) as month, SUM(paid_amount) as total')
                ->groupBy('month')
                ->pluck('total', 'month')
                ->toArray(),
            'statusBreakdown' => Payment::where('school_id', $schoolId)
                ->selectRaw('status, COUNT(*) as count, SUM(amount) as total')
                ->groupBy('status')
                ->get()
                ->toArray(),
            'totalRevenue' => Payment::where('school_id', $schoolId)->where('status', 'paid')->sum('paid_amount'),
            'totalPending' => Payment::where('school_id', $schoolId)->whereIn('status', ['pending', 'partial'])->sum('balance'),
        ];

        return view('reports.financial', compact('data'));
    }

    public function students(Request $request)
    {
        $schoolId = $this->getSchoolId();

        $data = [
            'totalActive' => Student::where('school_id', $schoolId)->where('status', 'active')->count(),
            'byClass' => Student::where('school_id', $schoolId)
                ->where('status', 'active')
                ->selectRaw('class_id, COUNT(*) as count')
                ->groupBy('class_id')
                ->with('class_')
                ->get(),
            'byGender' => DB::table('students')
                ->join('users', 'students.user_id', '=', 'users.id')
                ->where('students.school_id', $schoolId)
                ->where('students.status', 'active')
                ->selectRaw('users.gender, COUNT(*) as count')
                ->groupBy('users.gender')
                ->pluck('count', 'gender')
                ->toArray(),
        ];

        return view('reports.students', compact('data'));
    }
}
