<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\SchoolClass;
use App\Models\AiInsight;
use App\Services\AiService;
use Illuminate\Http\Request;

class AiController extends Controller
{
    public function __construct(private AiService $aiService) {}

    public function index(Request $request)
    {
        $schoolId = $request->user()->school_id;

        $insights = AiInsight::where('school_id', $schoolId)
            ->with(['student.user', 'class'])
            ->latest()
            ->paginate(20);

        return view('ai.index', compact('insights'));
    }

    public function analyzeStudent(Student $student)
    {
        $insights = $this->aiService->analyzeStudentPerformance($student);

        return back()->with('success', 'Analysis complete. ' . count($insights) . ' insights generated.');
    }

    public function analyzeClass(SchoolClass $class)
    {
        $result = $this->aiService->analyzeClassPerformance($class);

        return back()->with('success', 'Class analysis complete.');
    }

    public function assistant(Request $request)
    {
        $schoolId = $request->user()->school_id;
        $insights = $this->aiService->getDashboardInsights($schoolId);

        return view('ai.assistant', compact('insights'));
    }

    public function markRead(AiInsight $insight)
    {
        $insight->update(['is_read' => true]);
        return back();
    }
}
