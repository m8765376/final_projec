<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Grade;
use App\Models\Attendance;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class AIController extends Controller
{
    public function index()
    {
        return view('ai.index');
    }

    public function analyzeStudent(Request $request)
    {
        $request->validate(['student_id' => 'required|exists:students,id']);

        $student = Student::with(['user', 'grades.subject', 'attendances', 'class_'])->find($request->student_id);

        $analysis = $this->generateStudentAnalysis($student);

        return view('ai.student-analysis', compact('student', 'analysis'));
    }

    public function suggestStudyPlan(Request $request)
    {
        $request->validate(['student_id' => 'required|exists:students,id']);

        $student = Student::with(['grades.subject'])->find($request->student_id);
        $plan = $this->generateStudyPlan($student);

        return view('ai.study-plan', compact('student', 'plan'));
    }

    public function summarizeLesson(Request $request)
    {
        $request->validate(['content' => 'required|string|min:50']);

        $summary = $this->generateSummary($request->content);

        return view('ai.summary', compact('summary'));
    }

    public function detectWeakStudents(Request $request)
    {
        $schoolId = $this->getSchoolId();

        $weakStudents = Grade::where('school_id', $schoolId)
            ->selectRaw('student_id, AVG(total_score) as avg_score')
            ->groupBy('student_id')
            ->having('avg_score', '<', 60)
            ->with('student.user')
            ->get();

        // Send notifications for weak students
        foreach ($weakStudents as $record) {
            if ($record->student) {
                Notification::create([
                    'school_id' => $schoolId,
                    'user_id' => $record->student->user_id,
                    'title' => 'تنبيه أداء أكاديمي',
                    'body' => 'معدلك الحالي ' . round($record->avg_score, 1) . '%. يرجى مراجعة دروسك والتواصل مع مدرسيك.',
                    'type' => 'warning',
                ]);
            }
        }

        return view('ai.weak-students', compact('weakStudents'));
    }

    private function generateStudentAnalysis(Student $student): array
    {
        $grades = $student->grades;
        $attendances = $student->attendances;

        $avgScore = $grades->avg('total_score') ?? 0;
        $attendanceRate = $student->getAttendanceRate();

        $subjectPerformance = $grades->groupBy('subject_id')->map(function ($subjectGrades) {
            return [
                'subject' => $subjectGrades->first()->subject->name ?? 'N/A',
                'average' => round($subjectGrades->avg('total_score'), 2),
                'trend' => $subjectGrades->count() >= 2
                    ? ($subjectGrades->last()->total_score > $subjectGrades->first()->total_score ? 'improving' : 'declining')
                    : 'stable',
            ];
        })->values()->toArray();

        $strengths = collect($subjectPerformance)->where('average', '>=', 80)->pluck('subject')->toArray();
        $weaknesses = collect($subjectPerformance)->where('average', '<', 60)->pluck('subject')->toArray();

        $overallStatus = 'average';
        if ($avgScore >= 90 && $attendanceRate >= 90) $overallStatus = 'excellent';
        elseif ($avgScore >= 75 && $attendanceRate >= 80) $overallStatus = 'good';
        elseif ($avgScore < 60 || $attendanceRate < 70) $overallStatus = 'needs_attention';

        $recommendations = [];
        if ($avgScore < 60) $recommendations[] = 'يحتاج الطالب إلى دروس تقوية في المواد الضعيفة';
        if ($attendanceRate < 80) $recommendations[] = 'يجب متابعة حضور الطالب والتواصل مع ولي الأمر';
        if (!empty($weaknesses)) $recommendations[] = 'التركيز على تحسين الأداء في: ' . implode(', ', $weaknesses);
        if ($avgScore >= 90) $recommendations[] = 'طالب متفوق - يمكن إشراكه في مسابقات وأنشطة إثرائية';

        return [
            'average_score' => round($avgScore, 2),
            'attendance_rate' => $attendanceRate,
            'subject_performance' => $subjectPerformance,
            'strengths' => $strengths,
            'weaknesses' => $weaknesses,
            'overall_status' => $overallStatus,
            'recommendations' => $recommendations,
        ];
    }

    private function generateStudyPlan(Student $student): array
    {
        $grades = $student->grades->groupBy('subject_id');
        $plan = [];

        foreach ($grades as $subjectId => $subjectGrades) {
            $avg = $subjectGrades->avg('total_score');
            $subject = $subjectGrades->first()->subject;

            if (!$subject) continue;

            $hoursPerWeek = 2;
            $priority = 'medium';
            $tips = [];

            if ($avg < 60) {
                $hoursPerWeek = 5;
                $priority = 'high';
                $tips = ['مراجعة الأساسيات', 'حل تمارين إضافية يومياً', 'طلب مساعدة المدرس', 'حضور دروس تقوية'];
            } elseif ($avg < 75) {
                $hoursPerWeek = 3;
                $priority = 'medium';
                $tips = ['مراجعة الدروس أسبوعياً', 'حل نماذج امتحانات سابقة', 'المشاركة في الفصل'];
            } else {
                $hoursPerWeek = 2;
                $priority = 'low';
                $tips = ['المحافظة على المستوى', 'مساعدة الزملاء', 'حل مسائل متقدمة'];
            }

            $plan[] = [
                'subject' => $subject->name,
                'current_average' => round($avg, 2),
                'target_average' => min(100, round($avg + 10, 2)),
                'hours_per_week' => $hoursPerWeek,
                'priority' => $priority,
                'tips' => $tips,
            ];
        }

        usort($plan, fn($a, $b) => $a['current_average'] <=> $b['current_average']);

        return $plan;
    }

    private function generateSummary(string $content): string
    {
        // Try to use AI API if configured
        $apiKey = config('app.ai_api_key', env('AI_API_KEY'));

        if ($apiKey) {
            try {
                $response = Http::withHeaders([
                    'Authorization' => 'Bearer ' . $apiKey,
                    'Content-Type' => 'application/json',
                ])->post('https://api.openai.com/v1/chat/completions', [
                    'model' => env('AI_MODEL', 'gpt-3.5-turbo'),
                    'messages' => [
                        ['role' => 'system', 'content' => 'أنت مساعد تعليمي. قم بتلخيص الدرس التالي بشكل مبسط ومنظم مع نقاط رئيسية.'],
                        ['role' => 'user', 'content' => $content],
                    ],
                    'max_tokens' => 1000,
                ]);

                if ($response->successful()) {
                    return $response->json('choices.0.message.content', 'تعذر إنشاء الملخص');
                }
            } catch (\Exception $e) {
                // Fall through to local summary
            }
        }

        // Local fallback: basic extractive summary
        $sentences = preg_split('/[.!?،؟]+/', $content);
        $sentences = array_filter($sentences, fn($s) => mb_strlen(trim($s)) > 20);
        $summary = implode('. ', array_slice($sentences, 0, min(5, count($sentences))));

        return "ملخص الدرس:\n\n" . $summary . "\n\n(ملخص تلقائي - للحصول على ملخصات أفضل، قم بإعداد مفتاح AI API)";
    }
}
