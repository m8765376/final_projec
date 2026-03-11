<?php

namespace App\Services;

use App\Models\Student;
use App\Models\User;
use App\Models\ParentModel;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class StudentService
{
    public function createStudent(array $data, array $parentData = []): Student
    {
        return DB::transaction(function () use ($data, $parentData) {
            // Create user account for student
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password'] ?? 'password123'),
                'phone' => $data['phone'] ?? null,
                'school_id' => $data['school_id'],
                'branch_id' => $data['branch_id'] ?? null,
                'status' => 'active',
            ]);
            $user->assignRole('student');

            // Create student record
            $student = Student::create([
                'user_id' => $user->id,
                'school_id' => $data['school_id'],
                'branch_id' => $data['branch_id'] ?? null,
                'class_id' => $data['class_id'] ?? null,
                'student_id' => $data['student_id'] ?? $this->generateStudentId($data['school_id']),
                'national_id' => $data['national_id'] ?? null,
                'date_of_birth' => $data['date_of_birth'] ?? null,
                'gender' => $data['gender'] ?? null,
                'blood_group' => $data['blood_group'] ?? null,
                'address' => $data['address'] ?? null,
                'admission_date' => $data['admission_date'] ?? now(),
                'previous_school' => $data['previous_school'] ?? null,
                'status' => 'active',
                'qr_code' => Str::uuid()->toString(),
            ]);

            // Handle parent creation/attachment
            if (!empty($parentData)) {
                $this->attachParent($student, $parentData);
            }

            return $student;
        });
    }

    public function updateStudent(Student $student, array $data): Student
    {
        if (isset($data['name']) || isset($data['email']) || isset($data['phone'])) {
            $student->user->update(array_filter([
                'name' => $data['name'] ?? null,
                'email' => $data['email'] ?? null,
                'phone' => $data['phone'] ?? null,
            ]));
        }

        $student->update(array_filter([
            'class_id' => $data['class_id'] ?? null,
            'branch_id' => $data['branch_id'] ?? null,
            'national_id' => $data['national_id'] ?? null,
            'date_of_birth' => $data['date_of_birth'] ?? null,
            'gender' => $data['gender'] ?? null,
            'blood_group' => $data['blood_group'] ?? null,
            'address' => $data['address'] ?? null,
            'status' => $data['status'] ?? null,
        ]));

        return $student->fresh();
    }

    public function deleteStudent(Student $student): bool
    {
        return DB::transaction(function () use ($student) {
            $student->user->delete();
            return $student->delete();
        });
    }

    public function attachParent(Student $student, array $parentData): ParentModel
    {
        $parentUser = User::create([
            'name' => $parentData['name'],
            'email' => $parentData['email'],
            'password' => Hash::make($parentData['password'] ?? 'password123'),
            'phone' => $parentData['phone'] ?? null,
            'school_id' => $student->school_id,
            'status' => 'active',
        ]);
        $parentUser->assignRole('parent');

        $parent = ParentModel::create([
            'user_id' => $parentUser->id,
            'school_id' => $student->school_id,
            'occupation' => $parentData['occupation'] ?? null,
            'national_id' => $parentData['national_id'] ?? null,
            'address' => $parentData['address'] ?? null,
        ]);

        $student->update(['parent_id' => $parent->id]);

        return $parent;
    }

    private function generateStudentId(int $schoolId): string
    {
        $prefix = 'STD-' . str_pad($schoolId, 3, '0', STR_PAD_LEFT);
        $last = Student::where('school_id', $schoolId)
            ->where('student_id', 'like', $prefix . '%')
            ->orderBy('student_id', 'desc')
            ->first();

        if ($last) {
            $num = (int) substr($last->student_id, -5);
            return $prefix . '-' . str_pad($num + 1, 5, '0', STR_PAD_LEFT);
        }

        return $prefix . '-00001';
    }
}
