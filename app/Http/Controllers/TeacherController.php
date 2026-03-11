<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use App\Models\User;
use App\Models\Subject;
use App\Models\Branch;
use App\Models\SchoolClass;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class TeacherController extends Controller
{
    public function index(Request $request)
    {
        $schoolId = $request->user()->school_id;

        $teachers = Teacher::where('school_id', $schoolId)
            ->with(['user', 'subjects', 'branch'])
            ->when($request->search, function ($q, $search) {
                $q->whereHas('user', fn ($uq) =>
                    $uq->where('name', 'like', "%{$search}%")
                );
            })
            ->latest()
            ->paginate(15);

        return view('teachers.index', compact('teachers'));
    }

    public function create()
    {
        $user = auth()->user();
        $subjects = Subject::where('school_id', $user->school_id)->where('status', 'active')->get();
        $branches = Branch::where('school_id', $user->school_id)->where('status', 'active')->get();

        return view('teachers.create', compact('subjects', 'branches'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'nullable|string|max:20',
            'branch_id' => 'nullable|exists:branches,id',
            'specialization' => 'nullable|string|max:255',
            'qualification' => 'nullable|string|max:255',
            'join_date' => 'nullable|date',
            'salary' => 'nullable|numeric|min:0',
            'subjects' => 'nullable|array',
            'subjects.*' => 'exists:subjects,id',
        ]);

        $schoolId = $request->user()->school_id;

        DB::transaction(function () use ($data, $schoolId) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make('password123'),
                'phone' => $data['phone'] ?? null,
                'school_id' => $schoolId,
                'branch_id' => $data['branch_id'] ?? null,
                'status' => 'active',
            ]);
            $user->assignRole('teacher');

            $teacher = Teacher::create([
                'user_id' => $user->id,
                'school_id' => $schoolId,
                'branch_id' => $data['branch_id'] ?? null,
                'specialization' => $data['specialization'] ?? null,
                'qualification' => $data['qualification'] ?? null,
                'join_date' => $data['join_date'] ?? now(),
                'salary' => $data['salary'] ?? null,
                'status' => 'active',
            ]);

            if (!empty($data['subjects'])) {
                $teacher->subjects()->attach($data['subjects']);
            }
        });

        return redirect()->route('teachers.index')
            ->with('success', 'Teacher added successfully.');
    }

    public function show(Teacher $teacher)
    {
        $teacher->load(['user', 'subjects', 'classes.students', 'branch']);
        return view('teachers.show', compact('teacher'));
    }

    public function edit(Teacher $teacher)
    {
        $user = auth()->user();
        $subjects = Subject::where('school_id', $user->school_id)->where('status', 'active')->get();
        $branches = Branch::where('school_id', $user->school_id)->where('status', 'active')->get();
        $classes = SchoolClass::where('school_id', $user->school_id)->where('status', 'active')->get();

        return view('teachers.edit', compact('teacher', 'subjects', 'branches', 'classes'));
    }

    public function update(Request $request, Teacher $teacher)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $teacher->user_id,
            'phone' => 'nullable|string|max:20',
            'branch_id' => 'nullable|exists:branches,id',
            'specialization' => 'nullable|string|max:255',
            'qualification' => 'nullable|string|max:255',
            'salary' => 'nullable|numeric|min:0',
            'status' => 'nullable|in:active,inactive,on_leave',
            'subjects' => 'nullable|array',
        ]);

        DB::transaction(function () use ($data, $teacher) {
            $teacher->user->update([
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'] ?? null,
            ]);

            $teacher->update(array_filter([
                'branch_id' => $data['branch_id'] ?? null,
                'specialization' => $data['specialization'] ?? null,
                'qualification' => $data['qualification'] ?? null,
                'salary' => $data['salary'] ?? null,
                'status' => $data['status'] ?? null,
            ]));

            if (isset($data['subjects'])) {
                $teacher->subjects()->sync($data['subjects']);
            }
        });

        return redirect()->route('teachers.show', $teacher)
            ->with('success', 'Teacher updated successfully.');
    }

    public function destroy(Teacher $teacher)
    {
        DB::transaction(function () use ($teacher) {
            $teacher->user->delete();
            $teacher->delete();
        });

        return redirect()->route('teachers.index')
            ->with('success', 'Teacher deleted successfully.');
    }
}
