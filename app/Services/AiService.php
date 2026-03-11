<?php

namespace App\Services;

use App\Models\Student;
use App\Models\SchoolClass;
use App\Models\AiInsight;
use App\Models\Attendance;
use App\Models\Grade;
use Illuminate\Support\Collection;
use Carbon\Carbon;

class AiService
{
    /**
     * Analyze student performance and generate insights.
     */
    public function analyzeStudentPerformance(Student $student): array
    {
        $insights = [];

        // Analyze grades trend
        $gradesTrend = $this->analyzeGradesTrend($student);
        if ($gradesTrend) {
            $insights[] = $gradesTrend;
        }

        // Analyze attendance
        $attendanceInsight = $this->analyzeAttendance($student);
        if ($attendanceInsight) {
            $insights[] = $attendanceInsight;
        }

        // Generate recommendations
        $recommendations = $this->generateRecommendations($student);
        if ($recommendations) {
            $insights[] = $recommendations;
        }

        // Store insights
        foreach ($insights as $insight) {
            AiInsight::create(array_merge($insight, [
                'school_id' => $student->school_id,
                'student_id' => $student->id,
                'class_id' => $student->class_id,
            ]));
        }

        return $insights;
    }

    /**
     * Analyze class performance.
     */
    public function analyzeClassPerformance(SchoolClass $class): array
    {
        $students = $class->students()->where('status', 'active')->get();
        $totalStudents = $students->count();

        if ($totalStudents === 0) {
            return ['message' => 'No active students in this class.'];
        }

        $gpas = $students->map(fn ($s) => $s->calculateGPA());
        $attendanceRates = $students->map(fn ($s) => $s->getAttendanceRate());

        $averageGpa = $gpas->average();
        $averageAttendance = $attendanceRates->average();
        $atRiskStudents = $students->filter(fn ($s) => $s->calculateGPA() < 60)->count();
        $lowAttendance = $students->filter(fn ($s) => $s->getAttendanceRate() < 80)->count();

        $classInsight = [
            'type' => 'class_performance',
            'title' => 'Class Performance Summary - ' . $class->name,
            'content' => "Average GPA: {$averageGpa}%. Average Attendance: {$averageAttendance}%. "
                . "At-risk students: {$atRiskStudents}/{$totalStudents}. "
                . "Low attendance students: {$lowAttendance}/{$totalStudents}.",
            'data' => [
                'average_gpa' => round($averageGpa, 2),
                'average_attendance' => round($averageAttendance, 2),
                'total_students' => $totalStudents,
                'at_risk_count' => $atRiskStudents,
                'low_attendance_count' => $lowAttendance,
                'gpa_distribution' => [
                    'excellent' => $gpas->filter(fn ($g) => $g >= 90)->count(),
                    'good' => $gpas->filter(fn ($g) => $g >= 75 && $g < 90)->count(),
                    'average' => $gpas->filter(fn ($g) => $g >= 60 && $g < 75)->count(),
                    'below_average' => $gpas->filter(fn ($g) => $g < 60)->count(),
                ],
            ],
            'confidence_score' => 0.85,
            'priority' => $atRiskStudents > ($totalStudents * 0.3) ? 'high' : 'medium',
        ];

        AiInsight::create(array_merge($classInsight, [
            'school_id' => $class->school_id,
            'class_id' => $class->id,
        ]));

        return $classInsight;
    }

    /**
     * Get AI-powered suggestions for a school dashboard.
     */
    public function getDashboardInsights(int $schoolId): Collection
    {
        return AiInsight::where('school_id', $schoolId)
            ->where('is_read', false)
            ->orderByRaw("FIELD(priority, 'high', 'medium', 'low')")
            ->latest()
            ->take(10)
            ->get();
    }

    private function analyzeGradesTrend(Student $student): ?array
    {
        $grades = $student->grades()
            ->orderBy('created_at', 'desc')
            ->take(20)
            ->get();

        if ($grades->count() < 3) {
            return null;
        }

        $recentAvg = $grades->take(5)->average(fn ($g) => ($g->score / $g->max_score) * 100);
        $olderAvg = $grades->skip(5)->average(fn ($g) => ($g->score / $g->max_score) * 100);

        if ($olderAvg == 0) return null;

        $trend = $recentAvg - $olderAvg;
        $trendDirection = $trend > 0 ? 'improving' : ($trend < -5 ? 'declining' : 'stable');

        $priority = match (true) {
            $trend < -10 => 'high',
            $trend < -5 => 'medium',
            default => 'low',
        };

        return [
            'type' => 'grade_trend',
            'title' => "Grade Trend: {$trendDirection}",
            'content' => "Student's recent average ({$this->round($recentAvg)}%) compared to previous ({$this->round($olderAvg)}%). "
                . "Trend: {$trendDirection} ({$this->round($trend)}% change).",
            'data' => [
                'recent_average' => $this->round($recentAvg),
                'previous_average' => $this->round($olderAvg),
                'trend_direction' => $trendDirection,
                'change_percentage' => $this->round($trend),
            ],
            'confidence_score' => 0.80,
            'priority' => $priority,
        ];
    }

    private function analyzeAttendance(Student $student): ?array
    {
        $rate = $student->getAttendanceRate(
            Carbon::now()->subMonth()->toDateString(),
            Carbon::now()->toDateString()
        );

        $absentDays = Attendance::where('student_id', $student->id)
            ->where('status', 'absent')
            ->where('date', '>=', Carbon::now()->subMonth())
            ->count();

        if ($rate >= 90) {
            return null; // Good attendance, no alert needed
        }

        $priority = match (true) {
            $rate < 70 => 'high',
            $rate < 80 => 'medium',
            default => 'low',
        };

        return [
            'type' => 'attendance_alert',
            'title' => 'Low Attendance Alert',
            'content' => "Attendance rate in the last 30 days: {$rate}%. "
                . "Total absent days: {$absentDays}. Immediate action recommended.",
            'data' => [
                'attendance_rate' => $rate,
                'absent_days' => $absentDays,
                'period' => 'last_30_days',
            ],
            'confidence_score' => 0.95,
            'priority' => $priority,
        ];
    }

    private function generateRecommendations(Student $student): ?array
    {
        $gpa = $student->calculateGPA();
        $attendanceRate = $student->getAttendanceRate();
        $recommendations = [];

        if ($gpa < 60) {
            $recommendations[] = 'Consider additional tutoring sessions for core subjects.';
            $recommendations[] = 'Schedule a meeting with parents to discuss academic support.';
        }

        if ($attendanceRate < 80) {
            $recommendations[] = 'Contact parents regarding frequent absences.';
            $recommendations[] = 'Investigate potential causes for low attendance.';
        }

        // Check weak subjects
        $weakSubjects = $student->grades()
            ->select('subject_id')
            ->selectRaw('AVG(score / max_score * 100) as avg_score')
            ->groupBy('subject_id')
            ->having('avg_score', '<', 60)
            ->with('subject')
            ->get();

        foreach ($weakSubjects as $weak) {
            if ($weak->subject) {
                $recommendations[] = "Needs improvement in {$weak->subject->name} (average: {$this->round($weak->avg_score)}%).";
            }
        }

        if (empty($recommendations)) {
            return null;
        }

        return [
            'type' => 'recommendations',
            'title' => 'Performance Improvement Recommendations',
            'content' => implode(' ', $recommendations),
            'data' => [
                'gpa' => $gpa,
                'attendance_rate' => $attendanceRate,
                'recommendations' => $recommendations,
            ],
            'confidence_score' => 0.75,
            'priority' => $gpa < 50 ? 'high' : 'medium',
        ];
    }

    private function round(float $value): float
    {
        return round($value, 2);
    }
}
