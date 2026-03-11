<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\SchoolClass;
use App\Models\Branch;
use App\Services\StudentService;
use App\Http\Requests\StudentRequest;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function __construct(private StudentService $studentService) {}

    public function index(Request $request)
    {
        $user = $request->user();
        $schoolId = $user->school_id;

        $students = Student::where('school_id', $schoolId)
            ->with(['user', 'class', 'branch'])
            ->when($request->search, function ($q, $search) {
                $q->whereHas('user', fn ($uq) =>
                    $uq->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                );
            })
            ->when($request->class_id, fn ($q, $c) => $q->where('class_id', $c))
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->latest()
            ->paginate(15);

        $classes = SchoolClass::where('school_id', $schoolId)->get();

        return view('students.index', compact('students', 'classes'));
    }

    public function create()
    {
        $user = auth()->user();
        $classes = SchoolClass::where('school_id', $user->school_id)->where('status', 'active')->get();
        $branches = Branch::where('school_id', $user->school_id)->where('status', 'active')->get();

        return view('students.create', compact('classes', 'branches'));
    }

    public function store(StudentRequest $request)
    {
        $data = $request->validated();
        $data['school_id'] = $request->user()->school_id;

        $parentData = [];
        if ($request->filled('parent_name')) {
            $parentData = [
                'name' => $request->parent_name,
                'email' => $request->parent_email,
                'phone' => $request->parent_phone,
                'occupation' => $request->parent_occupation,
            ];
        }

        $student = $this->studentService->createStudent($data, $parentData);

        return redirect()->route('students.show', $student)
            ->with('success', 'Student added successfully.');
    }

    public function show(Student $student)
    {
        $student->load(['user', 'class', 'branch', 'parent.user', 'grades.subject', 'attendances']);

        $gpa = $student->calculateGPA();
        $attendanceRate = $student->getAttendanceRate();

        return view('students.show', compact('student', 'gpa', 'attendanceRate'));
    }

    public function edit(Student $student)
    {
        $user = auth()->user();
        $classes = SchoolClass::where('school_id', $user->school_id)->where('status', 'active')->get();
        $branches = Branch::where('school_id', $user->school_id)->where('status', 'active')->get();

        return view('students.edit', compact('student', 'classes', 'branches'));
    }

    public function update(StudentRequest $request, Student $student)
    {
        $this->studentService->updateStudent($student, $request->validated());

        return redirect()->route('students.show', $student)
            ->with('success', 'Student updated successfully.');
    }

    public function destroy(Student $student)
    {
        $this->studentService->deleteStudent($student);

        return redirect()->route('students.index')
            ->with('success', 'Student deleted successfully.');
    }
}
