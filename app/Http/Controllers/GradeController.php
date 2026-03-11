<?php

namespace App\Http\Controllers;

use App\Models\Grade;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\Student;
use App\Models\AcademicYear;
use App\Services\GradeService;
use Illuminate\Http\Request;

class GradeController extends Controller
{
    public function __construct(private GradeService $gradeService) {}

    public function index(Request $request)
    {
        $schoolId = $request->user()->school_id;
        $classes = SchoolClass::where('school_id', $schoolId)->where('status', 'active')->get();
        $subjects = Subject::where('school_id', $schoolId)->where('status', 'active')->get();

        $grades = Grade::where('school_id', $schoolId)
            ->with(['student.user', 'subject', 'class'])
            ->when($request->class_id, fn ($q, $c) => $q->where('class_id', $c))
            ->when($request->subject_id, fn ($q, $s) => $q->where('subject_id', $s))
            ->latest()
            ->paginate(20);

        return view('grades.index', compact('grades', 'classes', 'subjects'));
    }

    public function create(Request $request)
    {
        $schoolId = $request->user()->school_id;
        $classes = SchoolClass::where('school_id', $schoolId)->where('status', 'active')->get();
        $subjects = Subject::where('school_id', $schoolId)->where('status', 'active')->get();
        $students = collect();

        if ($request->class_id) {
            $students = Student::where('class_id', $request->class_id)
                ->where('status', 'active')
                ->with('user')
                ->get();
        }

        return view('grades.create', compact('classes', 'subjects', 'students'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'class_id' => 'required|exists:classes,id',
            'subject_id' => 'required|exists:subjects,id',
            'academic_year_id' => 'required|exists:academic_years,id',
            'grades' => 'required|array',
            'grades.*.student_id' => 'required|exists:students,id',
            'grades.*.score' => 'required|numeric|min:0',
            'grades.*.max_score' => 'required|numeric|min:1',
        ]);

        $schoolId = $request->user()->school_id;
        $teacherId = $request->user()->teacher?->id;

        foreach ($request->grades as $gradeData) {
            $this->gradeService->storeGrade([
                'school_id' => $schoolId,
                'student_id' => $gradeData['student_id'],
                'class_id' => $request->class_id,
                'subject_id' => $request->subject_id,
                'teacher_id' => $teacherId,
                'academic_year_id' => $request->academic_year_id,
                'score' => $gradeData['score'],
                'max_score' => $gradeData['max_score'],
                'remarks' => $gradeData['remarks'] ?? null,
            ]);
        }

        return redirect()->route('grades.index')
            ->with('success', 'Grades saved successfully.');
    }

    public function show(Grade $grade)
    {
        $grade->load(['student.user', 'subject', 'class', 'teacher.user']);
        return view('grades.show', compact('grade'));
    }

    public function report(Request $request)
    {
        $schoolId = $request->user()->school_id;
        $classes = SchoolClass::where('school_id', $schoolId)->where('status', 'active')->get();
        $rankings = collect();

        if ($request->class_id && $request->academic_year_id) {
            $rankings = $this->gradeService->calculateClassRankings(
                $request->class_id,
                $request->academic_year_id
            );
        }

        $academicYears = AcademicYear::where('school_id', $schoolId)->get();

        return view('grades.report', compact('classes', 'rankings', 'academicYears'));
    }
}
