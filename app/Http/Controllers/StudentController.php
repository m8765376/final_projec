<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\User;
use App\Models\SchoolClass;
use App\Models\Branch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $schoolId = $this->getSchoolId();
        $query = Student::where('school_id', $schoolId)->with(['user', 'class_', 'branch']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('student_id', 'like', "%{$search}%")
                  ->orWhereHas('user', fn($q) => $q->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%"));
            });
        }

        if ($request->filled('class_id')) {
            $query->where('class_id', $request->class_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $students = $query->latest()->paginate(20);
        $classes = SchoolClass::where('school_id', $schoolId)->where('is_active', true)->get();

        return view('students.index', compact('students', 'classes'));
    }

    public function create()
    {
        $schoolId = $this->getSchoolId();
        $classes = SchoolClass::where('school_id', $schoolId)->where('is_active', true)->get();
        $branches = Branch::where('school_id', $schoolId)->where('is_active', true)->get();

        return view('students.create', compact('classes', 'branches'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'phone' => 'nullable|string|max:20',
            'gender' => 'required|in:male,female',
            'date_of_birth' => 'nullable|date',
            'class_id' => 'nullable|exists:classes,id',
            'branch_id' => 'nullable|exists:branches,id',
            'admission_date' => 'nullable|date',
            'blood_group' => 'nullable|string',
            'address' => 'nullable|string',
        ]);

        $schoolId = $this->getSchoolId();

        DB::transaction(function () use ($request, $schoolId) {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'phone' => $request->phone,
                'user_type' => 'student',
                'gender' => $request->gender,
                'date_of_birth' => $request->date_of_birth,
                'address' => $request->address,
                'school_id' => $schoolId,
                'branch_id' => $request->branch_id,
                'is_active' => true,
                'email_verified_at' => now(),
            ]);

            $user->assignRole('student');

            $studentId = 'STD-' . date('Y') . '-' . str_pad(Student::count() + 1, 4, '0', STR_PAD_LEFT);

            Student::create([
                'user_id' => $user->id,
                'school_id' => $schoolId,
                'branch_id' => $request->branch_id,
                'class_id' => $request->class_id,
                'student_id' => $studentId,
                'admission_number' => 'ADM-' . str_pad(Student::count() + 1, 4, '0', STR_PAD_LEFT),
                'admission_date' => $request->admission_date ?? now(),
                'blood_group' => $request->blood_group,
                'qr_code' => Str::uuid()->toString(),
                'status' => 'active',
            ]);
        });

        return redirect()->route('students.index')->with('success', 'تم إضافة الطالب بنجاح');
    }

    public function show(Student $student)
    {
        $student->load(['user', 'class_', 'branch', 'grades.subject', 'attendances', 'payments', 'certificates']);

        return view('students.show', compact('student'));
    }

    public function edit(Student $student)
    {
        $student->load('user');
        $schoolId = $this->getSchoolId();
        $classes = SchoolClass::where('school_id', $schoolId)->where('is_active', true)->get();
        $branches = Branch::where('school_id', $schoolId)->where('is_active', true)->get();

        return view('students.edit', compact('student', 'classes', 'branches'));
    }

    public function update(Request $request, Student $student)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $student->user_id,
            'phone' => 'nullable|string|max:20',
            'gender' => 'required|in:male,female',
            'date_of_birth' => 'nullable|date',
            'class_id' => 'nullable|exists:classes,id',
            'branch_id' => 'nullable|exists:branches,id',
            'status' => 'required|in:active,graduated,transferred,suspended,withdrawn',
            'blood_group' => 'nullable|string',
            'address' => 'nullable|string',
        ]);

        DB::transaction(function () use ($request, $student) {
            $student->user->update([
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'gender' => $request->gender,
                'date_of_birth' => $request->date_of_birth,
                'address' => $request->address,
                'branch_id' => $request->branch_id,
            ]);

            $student->update([
                'class_id' => $request->class_id,
                'branch_id' => $request->branch_id,
                'blood_group' => $request->blood_group,
                'status' => $request->status,
            ]);
        });

        return redirect()->route('students.show', $student)->with('success', 'تم تحديث بيانات الطالب بنجاح');
    }

    public function destroy(Student $student)
    {
        DB::transaction(function () use ($student) {
            $student->user->update(['is_active' => false]);
            $student->update(['status' => 'withdrawn']);
            $student->delete();
        });

        return redirect()->route('students.index')->with('success', 'تم حذف الطالب بنجاح');
    }
}
