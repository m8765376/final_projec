<?php

namespace App\Services;

use App\Models\School;
use App\Models\Branch;
use App\Models\User;
use App\Models\AcademicYear;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class SchoolService
{
    public function createSchool(array $data): School
    {
        return DB::transaction(function () use ($data) {
            $school = School::create($data);

            // Create default academic year
            AcademicYear::create([
                'school_id' => $school->id,
                'name' => date('Y') . '-' . (date('Y') + 1),
                'start_date' => date('Y') . '-09-01',
                'end_date' => (date('Y') + 1) . '-06-30',
                'is_current' => true,
            ]);

            return $school;
        });
    }

    public function updateSchool(School $school, array $data): School
    {
        $school->update($data);
        return $school->fresh();
    }

    public function deleteSchool(School $school): bool
    {
        return $school->delete();
    }

    public function createBranch(School $school, array $data): Branch
    {
        $data['school_id'] = $school->id;
        return Branch::create($data);
    }

    public function getSchoolStats(School $school): array
    {
        return [
            'total_students' => $school->students()->where('status', 'active')->count(),
            'total_teachers' => $school->teachers()->where('status', 'active')->count(),
            'total_classes' => $school->classes()->where('status', 'active')->count(),
            'total_branches' => $school->branches()->where('status', 'active')->count(),
            'total_subjects' => $school->subjects()->where('status', 'active')->count(),
            'total_payments' => $school->payments()->where('status', 'paid')->sum('paid_amount'),
            'pending_payments' => $school->payments()->where('status', 'pending')->sum('amount'),
        ];
    }
}
