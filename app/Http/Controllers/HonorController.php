<?php

namespace App\Http\Controllers;

use App\Models\HonorStudent;
use App\Models\Certificate;
use App\Models\SchoolClass;
use App\Models\AcademicYear;
use App\Services\GradeService;
use Illuminate\Http\Request;

class HonorController extends Controller
{
    public function __construct(private GradeService $gradeService) {}

    public function index(Request $request)
    {
        $schoolId = $request->user()->school_id;

        $honorStudents = HonorStudent::where('school_id', $schoolId)
            ->with(['student.user', 'class', 'academicYear'])
            ->orderBy('rank')
            ->when($request->class_id, fn ($q, $c) => $q->where('class_id', $c))
            ->paginate(20);

        $classes = SchoolClass::where('school_id', $schoolId)->get();
        $academicYears = AcademicYear::where('school_id', $schoolId)->get();

        return view('honor.index', compact('honorStudents', 'classes', 'academicYears'));
    }

    public function generate(Request $request)
    {
        $request->validate([
            'class_id' => 'required|exists:classes,id',
            'academic_year_id' => 'required|exists:academic_years,id',
        ]);

        $schoolId = $request->user()->school_id;
        $this->gradeService->generateHonorRoll(
            $schoolId,
            $request->class_id,
            $request->academic_year_id
        );

        return back()->with('success', 'Honor roll generated successfully.');
    }

    public function generateCertificate(HonorStudent $honorStudent)
    {
        $certificate = Certificate::create([
            'school_id' => $honorStudent->school_id,
            'student_id' => $honorStudent->student_id,
            'honor_student_id' => $honorStudent->id,
            'certificate_number' => Certificate::generateCertificateNumber(),
            'type' => 'honor',
            'title' => 'Honor Roll Certificate',
            'description' => "Awarded for achieving rank #{$honorStudent->rank} with GPA {$honorStudent->gpa}",
            'issue_date' => now(),
        ]);

        return view('honor.certificate', compact('honorStudent', 'certificate'));
    }
}
