<?php

namespace App\Services;

use App\Models\Grade;
use App\Models\Student;
use App\Models\SchoolClass;
use App\Models\HonorStudent;
use Illuminate\Support\Collection;

class GradeService
{
    public function storeGrade(array $data): Grade
    {
        $data['letter_grade'] = Grade::calculateLetterGrade(
            ($data['score'] / $data['max_score']) * 100
        );
        return Grade::create($data);
    }

    public function getStudentGrades(Student $student, ?int $academicYearId = null): Collection
    {
        $query = $student->grades()->with(['subject', 'category', 'teacher']);
        if ($academicYearId) {
            $query->where('academic_year_id', $academicYearId);
        }
        return $query->get();
    }

    public function getClassGrades(SchoolClass $class, ?int $subjectId = null): Collection
    {
        $query = $class->grades()->with(['student.user', 'subject']);
        if ($subjectId) {
            $query->where('subject_id', $subjectId);
        }
        return $query->get();
    }

    public function calculateClassRankings(int $classId, int $academicYearId): Collection
    {
        $students = Student::where('class_id', $classId)
            ->where('status', 'active')
            ->get();

        $rankings = $students->map(function ($student) use ($academicYearId) {
            return [
                'student' => $student,
                'gpa' => $student->calculateGPA($academicYearId),
            ];
        })->sortByDesc('gpa')->values();

        // Assign ranks
        return $rankings->map(function ($item, $index) {
            $item['rank'] = $index + 1;
            return $item;
        });
    }

    public function generateHonorRoll(int $schoolId, int $classId, int $academicYearId, int $topN = 10): Collection
    {
        $rankings = $this->calculateClassRankings($classId, $academicYearId);

        $honorStudents = $rankings->take($topN);

        foreach ($honorStudents as $item) {
            HonorStudent::updateOrCreate(
                [
                    'student_id' => $item['student']->id,
                    'class_id' => $classId,
                    'academic_year_id' => $academicYearId,
                ],
                [
                    'school_id' => $schoolId,
                    'gpa' => $item['gpa'],
                    'rank' => $item['rank'],
                    'honor_type' => 'top_10',
                ]
            );
        }

        return $honorStudents;
    }
}
