<?php

namespace App\Http\Controllers;

use App\Models\HonorStudent;
use App\Models\Student;
use App\Models\SchoolClass;
use App\Models\Grade;
use App\Models\Certificate;
use App\Models\AcademicYear;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class HonorController extends Controller
{
    public function index(Request $request)
    {
        $schoolId = $this->getSchoolId();
        $query = HonorStudent::where('school_id', $schoolId)->with(['student.user', 'class_', 'academicYear']);

        if ($request->filled('class_id')) $query->where('class_id', $request->class_id);
        if ($request->filled('term')) $query->where('term', $request->term);

        $honorStudents = $query->orderBy('rank')->paginate(30);
        $classes = SchoolClass::where('school_id', $schoolId)->where('is_active', true)->get();

        return view('honor.index', compact('honorStudents', 'classes'));
    }

    public function calculate(Request $request)
    {
        $request->validate([
            'class_id' => 'required|exists:classes,id',
            'term' => 'required|in:first,second,final',
        ]);

        $schoolId = $this->getSchoolId();
        $academicYear = AcademicYear::where('school_id', $schoolId)->where('is_current', true)->first();

        if (!$academicYear) {
            return back()->with('error', 'لا يوجد عام دراسي حالي');
        }

        // Calculate average scores per student
        $studentAverages = Grade::where('school_id', $schoolId)
            ->where('class_id', $request->class_id)
            ->where('academic_year_id', $academicYear->id)
            ->where('term', $request->term)
            ->selectRaw('student_id, AVG(total_score) as avg_score')
            ->groupBy('student_id')
            ->orderByDesc('avg_score')
            ->take(10)
            ->get();

        // Clear existing honor records for this class/term
        HonorStudent::where('school_id', $schoolId)
            ->where('class_id', $request->class_id)
            ->where('academic_year_id', $academicYear->id)
            ->where('term', $request->term)
            ->delete();

        $rank = 1;
        foreach ($studentAverages as $avg) {
            HonorStudent::create([
                'school_id' => $schoolId,
                'student_id' => $avg->student_id,
                'class_id' => $request->class_id,
                'academic_year_id' => $academicYear->id,
                'term' => $request->term,
                'rank' => $rank,
                'average_score' => round($avg->avg_score, 2),
                'gpa' => $this->scoreToGpa($avg->avg_score),
            ]);
            $rank++;
        }

        return redirect()->route('honor.index', ['class_id' => $request->class_id, 'term' => $request->term])
            ->with('success', 'تم حساب أوائل الطلاب بنجاح');
    }

    public function generateCertificate(HonorStudent $honor)
    {
        $honor->load(['student.user', 'class_', 'academicYear']);
        $school = $honor->student->school;

        $certificate = Certificate::create([
            'school_id' => $honor->school_id,
            'student_id' => $honor->student_id,
            'academic_year_id' => $honor->academic_year_id,
            'type' => 'honor',
            'title' => 'شهادة تفوق - المركز ' . $honor->rank,
            'description' => "تكريم الطالب {$honor->student->user->name} لحصوله على المركز {$honor->rank} في الفصل {$honor->class_->name}",
            'certificate_number' => 'CERT-' . Str::upper(Str::random(8)),
            'gpa' => $honor->gpa,
            'rank' => $honor->rank,
            'issue_date' => now(),
            'issued_by' => Auth::id(),
        ]);

        $honor->update(['certificate_id' => $certificate->id]);

        return view('honor.certificate', compact('honor', 'certificate', 'school'));
    }

    private function scoreToGpa($score): float
    {
        if ($score >= 95) return 4.00;
        if ($score >= 90) return 3.75;
        if ($score >= 85) return 3.50;
        if ($score >= 80) return 3.00;
        if ($score >= 75) return 2.50;
        if ($score >= 70) return 2.00;
        if ($score >= 65) return 1.50;
        if ($score >= 60) return 1.00;
        return 0.00;
    }
}
