<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use App\Models\User;
use App\Models\Branch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class TeacherController extends Controller
{
    public function index(Request $request)
    {
        $schoolId = $this->getSchoolId();
        $query = Teacher::where('school_id', $schoolId)->with(['user', 'branch']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('employee_id', 'like', "%{$search}%")
                  ->orWhereHas('user', fn($q) => $q->where('name', 'like', "%{$search}%"));
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $teachers = $query->latest()->paginate(20);
        return view('teachers.index', compact('teachers'));
    }

    public function create()
    {
        $schoolId = $this->getSchoolId();
        $branches = Branch::where('school_id', $schoolId)->where('is_active', true)->get();
        return view('teachers.create', compact('branches'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'phone' => 'nullable|string|max:20',
            'gender' => 'required|in:male,female',
            'branch_id' => 'nullable|exists:branches,id',
            'qualification' => 'nullable|string',
            'specialization' => 'nullable|string',
            'joining_date' => 'nullable|date',
            'salary' => 'nullable|numeric|min:0',
        ]);

        $schoolId = $this->getSchoolId();

        DB::transaction(function () use ($request, $schoolId) {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'phone' => $request->phone,
                'user_type' => 'teacher',
                'gender' => $request->gender,
                'school_id' => $schoolId,
                'branch_id' => $request->branch_id,
                'is_active' => true,
                'email_verified_at' => now(),
            ]);

            $user->assignRole('teacher');

            Teacher::create([
                'user_id' => $user->id,
                'school_id' => $schoolId,
                'branch_id' => $request->branch_id,
                'employee_id' => 'TCH-' . str_pad(Teacher::count() + 1, 4, '0', STR_PAD_LEFT),
                'qualification' => $request->qualification,
                'specialization' => $request->specialization,
                'joining_date' => $request->joining_date,
                'salary' => $request->salary,
            ]);
        });

        return redirect()->route('teachers.index')->with('success', 'تم إضافة المدرس بنجاح');
    }

    public function show(Teacher $teacher)
    {
        $teacher->load(['user', 'branch', 'homeClasses.students']);
        return view('teachers.show', compact('teacher'));
    }

    public function edit(Teacher $teacher)
    {
        $teacher->load('user');
        $schoolId = $this->getSchoolId();
        $branches = Branch::where('school_id', $schoolId)->where('is_active', true)->get();
        return view('teachers.edit', compact('teacher', 'branches'));
    }

    public function update(Request $request, Teacher $teacher)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $teacher->user_id,
            'phone' => 'nullable|string|max:20',
            'gender' => 'required|in:male,female',
            'branch_id' => 'nullable|exists:branches,id',
            'qualification' => 'nullable|string',
            'specialization' => 'nullable|string',
            'salary' => 'nullable|numeric|min:0',
            'status' => 'required|in:active,on_leave,resigned,terminated',
        ]);

        DB::transaction(function () use ($request, $teacher) {
            $teacher->user->update([
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'gender' => $request->gender,
                'branch_id' => $request->branch_id,
            ]);

            $teacher->update($request->only([
                'branch_id', 'qualification', 'specialization', 'salary', 'status',
            ]));
        });

        return redirect()->route('teachers.show', $teacher)->with('success', 'تم تحديث بيانات المدرس بنجاح');
    }

    public function destroy(Teacher $teacher)
    {
        DB::transaction(function () use ($teacher) {
            $teacher->user->update(['is_active' => false]);
            $teacher->update(['status' => 'terminated']);
            $teacher->delete();
        });

        return redirect()->route('teachers.index')->with('success', 'تم حذف المدرس بنجاح');
    }
}
