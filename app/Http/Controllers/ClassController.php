<?php

namespace App\Http\Controllers;

use App\Models\SchoolClass;
use App\Models\Branch;
use App\Models\AcademicYear;
use App\Models\Teacher;
use Illuminate\Http\Request;

class ClassController extends Controller
{
    public function index(Request $request)
    {
        $schoolId = $request->user()->school_id;

        $classes = SchoolClass::where('school_id', $schoolId)
            ->with(['branch', 'academicYear', 'teachers.user'])
            ->withCount('students')
            ->when($request->branch_id, fn ($q, $b) => $q->where('branch_id', $b))
            ->latest()
            ->paginate(15);

        $branches = Branch::where('school_id', $schoolId)->get();

        return view('classes.index', compact('classes', 'branches'));
    }

    public function create()
    {
        $user = auth()->user();
        $branches = Branch::where('school_id', $user->school_id)->where('status', 'active')->get();
        $academicYears = AcademicYear::where('school_id', $user->school_id)->get();
        $teachers = Teacher::where('school_id', $user->school_id)->where('status', 'active')->with('user')->get();

        return view('classes.create', compact('branches', 'academicYears', 'teachers'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'branch_id' => 'required|exists:branches,id',
            'academic_year_id' => 'required|exists:academic_years,id',
            'section' => 'nullable|string|max:50',
            'grade_level' => 'nullable|integer',
            'capacity' => 'nullable|integer|min:1',
            'room_number' => 'nullable|string|max:50',
        ]);

        $data['school_id'] = $request->user()->school_id;

        $class = SchoolClass::create($data);

        return redirect()->route('classes.show', $class)
            ->with('success', 'Class created successfully.');
    }

    public function show(SchoolClass $class)
    {
        $class->load(['branch', 'students.user', 'teachers.user', 'academicYear']);
        return view('classes.show', compact('class'));
    }

    public function edit(SchoolClass $class)
    {
        $user = auth()->user();
        $branches = Branch::where('school_id', $user->school_id)->where('status', 'active')->get();
        $academicYears = AcademicYear::where('school_id', $user->school_id)->get();

        return view('classes.edit', compact('class', 'branches', 'academicYears'));
    }

    public function update(Request $request, SchoolClass $class)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'branch_id' => 'required|exists:branches,id',
            'section' => 'nullable|string|max:50',
            'grade_level' => 'nullable|integer',
            'capacity' => 'nullable|integer|min:1',
            'room_number' => 'nullable|string|max:50',
            'status' => 'nullable|in:active,inactive',
        ]);

        $class->update($data);

        return redirect()->route('classes.show', $class)
            ->with('success', 'Class updated successfully.');
    }

    public function destroy(SchoolClass $class)
    {
        $class->delete();
        return redirect()->route('classes.index')
            ->with('success', 'Class deleted successfully.');
    }
}
