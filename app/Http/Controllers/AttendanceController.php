<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Student;
use App\Models\SchoolClass;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $schoolId = $this->getSchoolId();
        $query = Attendance::where('school_id', $schoolId)->with(['student.user', 'class_']);

        if ($request->filled('date')) {
            $query->whereDate('date', $request->date);
        } else {
            $query->whereDate('date', today());
        }

        if ($request->filled('class_id')) {
            $query->where('class_id', $request->class_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $attendances = $query->latest()->paginate(50);
        $classes = SchoolClass::where('school_id', $schoolId)->where('is_active', true)->get();

        return view('attendance.index', compact('attendances', 'classes'));
    }

    public function create(Request $request)
    {
        $schoolId = $this->getSchoolId();
        $classes = SchoolClass::where('school_id', $schoolId)->where('is_active', true)->get();
        $students = collect();

        if ($request->filled('class_id')) {
            $students = Student::where('class_id', $request->class_id)
                ->where('status', 'active')
                ->with('user')
                ->get();
        }

        $date = $request->date ?? today()->format('Y-m-d');

        return view('attendance.create', compact('classes', 'students', 'date'));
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

        $schoolId = $this->getSchoolId();

        foreach ($request->attendance as $record) {
            Attendance::updateOrCreate(
                [
                    'student_id' => $record['student_id'],
                    'date' => $request->date,
                ],
                [
                    'school_id' => $schoolId,
                    'class_id' => $request->class_id,
                    'status' => $record['status'],
                    'check_in_time' => $record['status'] === 'present' || $record['status'] === 'late' ? now()->format('H:i:s') : null,
                    'method' => 'manual',
                    'notes' => $record['notes'] ?? null,
                    'recorded_by' => Auth::id(),
                ]
            );

            // Notify parent for absent students
            if ($record['status'] === 'absent') {
                $student = Student::find($record['student_id']);
                if ($student && $student->user) {
                    Notification::create([
                        'school_id' => $schoolId,
                        'user_id' => $student->user_id,
                        'title' => 'تسجيل غياب',
                        'body' => "تم تسجيل غيابك بتاريخ {$request->date}",
                        'type' => 'warning',
                    ]);
                }
            }
        }

        return redirect()->route('attendance.index', ['class_id' => $request->class_id, 'date' => $request->date])
            ->with('success', 'تم تسجيل الحضور بنجاح');
    }

    // QR Code attendance
    public function scanQr(Request $request)
    {
        $request->validate([
            'qr_code' => 'required|string',
            'class_id' => 'required|exists:classes,id',
        ]);

        $student = Student::where('qr_code', $request->qr_code)->first();

        if (!$student) {
            return response()->json(['success' => false, 'message' => 'رمز QR غير صالح'], 404);
        }

        $existing = Attendance::where('student_id', $student->id)->whereDate('date', today())->first();

        if ($existing) {
            return response()->json(['success' => false, 'message' => 'تم تسجيل حضور هذا الطالب مسبقاً']);
        }

        Attendance::create([
            'school_id' => $student->school_id,
            'student_id' => $student->id,
            'class_id' => $request->class_id,
            'date' => today(),
            'status' => 'present',
            'check_in_time' => now()->format('H:i:s'),
            'method' => 'qr_code',
            'recorded_by' => Auth::id(),
        ]);

        return response()->json([
            'success' => true,
            'message' => "تم تسجيل حضور: {$student->user->name}",
            'student_name' => $student->user->name,
        ]);
    }

    public function report(Request $request)
    {
        $schoolId = $this->getSchoolId();
        $classes = SchoolClass::where('school_id', $schoolId)->where('is_active', true)->get();

        $stats = [];
        if ($request->filled('class_id') && $request->filled('month')) {
            $stats = Attendance::where('school_id', $schoolId)
                ->where('class_id', $request->class_id)
                ->whereMonth('date', $request->month)
                ->whereYear('date', $request->year ?? date('Y'))
                ->selectRaw('student_id, status, COUNT(*) as count')
                ->groupBy('student_id', 'status')
                ->with('student.user')
                ->get()
                ->groupBy('student_id');
        }

        return view('attendance.report', compact('classes', 'stats'));
    }
}
