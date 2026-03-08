<?php

namespace App\Http\Controllers;

use App\Models\Grade;
use App\Models\Student;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\AcademicYear;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GradeController extends Controller
{
    public function index(Request $request)
    {
        $schoolId = $this->getSchoolId();
        $query = Grade::where('school_id', $schoolId)->with(['student.user', 'subject', 'class_']);

        if ($request->filled('class_id')) {
            $query->where('class_id', $request->class_id);
        }
        if ($request->filled('subject_id')) {
            $query->where('subject_id', $request->subject_id);
        }
        if ($request->filled('term')) {
            $query->where('term', $request->term);
        }

        $grades = $query->latest()->paginate(30);
        $classes = SchoolClass::where('school_id', $schoolId)->where('is_active', true)->get();
        $subjects = Subject::where('school_id', $schoolId)->where('is_active', true)->get();

        return view('grades.index', compact('grades', 'classes', 'subjects'));
    }

    public function create(Request $request)
    {
        $schoolId = $this->getSchoolId();
        $classes = SchoolClass::where('school_id', $schoolId)->where('is_active', true)->get();
        $subjects = Subject::where('school_id', $schoolId)->where('is_active', true)->get();
        $students = collect();

        if ($request->filled('class_id')) {
            $students = Student::where('class_id', $request->class_id)->where('status', 'active')->with('user')->get();
        }

        return view('grades.create', compact('classes', 'subjects', 'students'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'class_id' => 'required|exists:classes,id',
            'subject_id' => 'required|exists:subjects,id',
            'term' => 'required|in:first,second,final',
            'grades' => 'required|array',
            'grades.*.student_id' => 'required|exists:students,id',
            'grades.*.midterm_score' => 'nullable|numeric|min:0|max:100',
            'grades.*.final_score' => 'nullable|numeric|min:0|max:100',
            'grades.*.homework_score' => 'nullable|numeric|min:0|max:100',
            'grades.*.participation_score' => 'nullable|numeric|min:0|max:100',
        ]);

        $schoolId = $this->getSchoolId();
        $academicYear = AcademicYear::where('school_id', $schoolId)->where('is_current', true)->first();

        foreach ($request->grades as $gradeData) {
            $grade = Grade::updateOrCreate(
                [
                    'student_id' => $gradeData['student_id'],
                    'class_id' => $request->class_id,
                    'subject_id' => $request->subject_id,
                    'term' => $request->term,
                    'academic_year_id' => $academicYear->id,
                ],
                [
                    'school_id' => $schoolId,
                    'midterm_score' => $gradeData['midterm_score'] ?? null,
                    'final_score' => $gradeData['final_score'] ?? null,
                    'homework_score' => $gradeData['homework_score'] ?? null,
                    'participation_score' => $gradeData['participation_score'] ?? null,
                    'graded_by' => Auth::id(),
                ]
            );

            $grade->calculateTotal();
            $grade->grade_letter = $grade->calculateGradeLetter();
            $grade->save();
        }

        return redirect()->route('grades.index', ['class_id' => $request->class_id, 'subject_id' => $request->subject_id])
            ->with('success', 'تم حفظ الدرجات بنجاح');
    }

    public function studentReport(Student $student)
    {
        $grades = $student->grades()->with(['subject', 'class_', 'academicYear'])->get()->groupBy('term');

        return view('grades.student-report', compact('student', 'grades'));
    }
}
