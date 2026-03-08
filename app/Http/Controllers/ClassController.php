<?php

namespace App\Http\Controllers;

use App\Models\SchoolClass;
use App\Models\AcademicYear;
use App\Models\Branch;
use App\Models\User;
use App\Models\Subject;
use Illuminate\Http\Request;

class ClassController extends Controller
{
    public function index(Request $request)
    {
        $schoolId = $this->getSchoolId();
        $query = SchoolClass::where('school_id', $schoolId)->with(['branch', 'homeTeacher', 'academicYear']);

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('grade_level')) {
            $query->where('grade_level', $request->grade_level);
        }

        $classes = $query->latest()->paginate(20);
        return view('classes.index', compact('classes'));
    }

    public function create()
    {
        $schoolId = $this->getSchoolId();
        $branches = Branch::where('school_id', $schoolId)->where('is_active', true)->get();
        $teachers = User::where('school_id', $schoolId)->where('user_type', 'teacher')->where('is_active', true)->get();
        $academicYears = AcademicYear::where('school_id', $schoolId)->get();
        $subjects = Subject::where('school_id', $schoolId)->where('is_active', true)->get();

        return view('classes.create', compact('branches', 'teachers', 'academicYears', 'subjects'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'grade_level' => 'required|string',
            'section' => 'nullable|string',
            'capacity' => 'required|integer|min:1',
            'room_number' => 'nullable|string',
            'branch_id' => 'nullable|exists:branches,id',
            'teacher_id' => 'nullable|exists:users,id',
            'academic_year_id' => 'required|exists:academic_years,id',
        ]);

        SchoolClass::create(array_merge(
            $request->only(['name', 'grade_level', 'section', 'capacity', 'room_number', 'branch_id', 'teacher_id', 'academic_year_id']),
            ['school_id' => $this->getSchoolId(), 'is_active' => true]
        ));

        return redirect()->route('classes.index')->with('success', 'تم إنشاء الفصل بنجاح');
    }

    public function show(SchoolClass $class)
    {
        $class->load(['students.user', 'subjects', 'homeTeacher', 'branch', 'academicYear']);
        return view('classes.show', compact('class'));
    }

    public function edit(SchoolClass $class)
    {
        $schoolId = $this->getSchoolId();
        $branches = Branch::where('school_id', $schoolId)->where('is_active', true)->get();
        $teachers = User::where('school_id', $schoolId)->where('user_type', 'teacher')->where('is_active', true)->get();
        $academicYears = AcademicYear::where('school_id', $schoolId)->get();

        return view('classes.edit', compact('class', 'branches', 'teachers', 'academicYears'));
    }

    public function update(Request $request, SchoolClass $class)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'grade_level' => 'required|string',
            'section' => 'nullable|string',
            'capacity' => 'required|integer|min:1',
            'room_number' => 'nullable|string',
            'branch_id' => 'nullable|exists:branches,id',
            'teacher_id' => 'nullable|exists:users,id',
            'is_active' => 'boolean',
        ]);

        $class->update($request->only([
            'name', 'grade_level', 'section', 'capacity', 'room_number', 'branch_id', 'teacher_id', 'is_active',
        ]));

        return redirect()->route('classes.show', $class)->with('success', 'تم تحديث الفصل بنجاح');
    }

    public function destroy(SchoolClass $class)
    {
        $class->delete();
        return redirect()->route('classes.index')->with('success', 'تم حذف الفصل بنجاح');
    }
}
