<?php

namespace App\Http\Controllers;

use App\Models\SchoolClass;
use App\Models\Attendance;
use App\Services\AttendanceService;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    public function __construct(private AttendanceService $attendanceService) {}

    public function index(Request $request)
    {
        $schoolId = $request->user()->school_id;
        $date = $request->date ?? Carbon::today()->toDateString();

        $classes = SchoolClass::where('school_id', $schoolId)
            ->where('status', 'active')
            ->withCount('students')
            ->get();

        return view('attendance.index', compact('classes', 'date'));
    }

    public function create(Request $request)
    {
        $classId = $request->class_id;
        $date = $request->date ?? Carbon::today()->toDateString();

        $class = SchoolClass::with(['students.user'])->findOrFail($classId);
        $existing = Attendance::where('class_id', $classId)
            ->where('date', $date)
            ->pluck('status', 'student_id')
            ->toArray();

        return view('attendance.create', compact('class', 'date', 'existing'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'class_id' => 'required|exists:classes,id',
            'date' => 'required|date',
            'attendance' => 'required|array',
            'attendance.*.student_id' => 'required|exists:students,id',
            'attendance.*.status' => 'required|in:present,absent,late,excused',
        ]);

        $class = SchoolClass::findOrFail($request->class_id);

        foreach ($request->attendance as $record) {
            $this->attendanceService->recordAttendance([
                'student_id' => $record['student_id'],
                'school_id' => $class->school_id,
                'branch_id' => $class->branch_id,
                'class_id' => $class->id,
                'date' => $request->date,
                'status' => $record['status'],
                'notes' => $record['notes'] ?? null,
            ]);
        }

        return redirect()->route('attendance.index')
            ->with('success', 'Attendance recorded successfully.');
    }

    public function qrScan()
    {
        return view('attendance.qr-scan');
    }

    public function qrProcess(Request $request)
    {
        $request->validate(['qr_code' => 'required|string']);

        $attendance = $this->attendanceService->recordQrAttendance($request->qr_code);

        if (!$attendance) {
            return back()->with('error', 'Invalid QR code or student not assigned to a class.');
        }

        return back()->with('success', 'Attendance recorded for ' . $attendance->student->user->name);
    }

    public function report(Request $request)
    {
        $schoolId = $request->user()->school_id;
        $classId = $request->class_id;
        $startDate = $request->start_date ?? Carbon::now()->startOfMonth()->toDateString();
        $endDate = $request->end_date ?? Carbon::now()->toDateString();

        $classes = SchoolClass::where('school_id', $schoolId)->where('status', 'active')->get();
        $stats = null;

        if ($classId) {
            $stats = $this->attendanceService->getAttendanceStats($classId, $startDate, $endDate);
        }

        return view('attendance.report', compact('classes', 'stats', 'classId', 'startDate', 'endDate'));
    }
}
