<?php

namespace Database\Seeders;

use App\Models\School;
use App\Models\Branch;
use App\Models\User;
use App\Models\AcademicYear;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SchoolSeeder extends Seeder
{
    public function run(): void
    {
        // Create Super Admin
        $superAdmin = User::create([
            'name' => 'مدير النظام',
            'email' => 'admin@school.com',
            'password' => Hash::make('password'),
            'user_type' => 'super_admin',
            'is_active' => true,
            'email_verified_at' => now(),
        ]);
        $superAdmin->assignRole('super_admin');

        // Create Demo School
        $school = School::create([
            'name' => 'مدرسة المستقبل الدولية',
            'name_en' => 'Future International School',
            'code' => 'FIS001',
            'email' => 'info@futureschool.com',
            'phone' => '+966501234567',
            'address' => 'الرياض، المملكة العربية السعودية',
            'city' => 'الرياض',
            'country' => 'SA',
            'type' => 'private',
            'subscription_plan' => 'enterprise',
            'subscription_start' => now(),
            'subscription_end' => now()->addYear(),
            'is_active' => true,
        ]);

        // Create Branch
        $branch = Branch::create([
            'school_id' => $school->id,
            'name' => 'الفرع الرئيسي',
            'code' => 'FIS-MAIN',
            'phone' => '+966501234568',
            'address' => 'الرياض، حي النخيل',
            'city' => 'الرياض',
            'is_active' => true,
        ]);

        // Create Academic Year
        AcademicYear::create([
            'school_id' => $school->id,
            'name' => '2024-2025',
            'start_date' => '2024-09-01',
            'end_date' => '2025-06-30',
            'is_current' => true,
        ]);

        // Create School Admin
        $schoolAdmin = User::create([
            'name' => 'أحمد محمد',
            'email' => 'school@school.com',
            'password' => Hash::make('password'),
            'user_type' => 'school_admin',
            'school_id' => $school->id,
            'is_active' => true,
            'email_verified_at' => now(),
        ]);
        $schoolAdmin->assignRole('school_admin');

        // Create Branch Admin
        $branchAdmin = User::create([
            'name' => 'خالد عبدالله',
            'email' => 'branch@school.com',
            'password' => Hash::make('password'),
            'user_type' => 'branch_admin',
            'school_id' => $school->id,
            'branch_id' => $branch->id,
            'is_active' => true,
            'email_verified_at' => now(),
        ]);
        $branchAdmin->assignRole('branch_admin');

        // Create Teacher
        $teacherUser = User::create([
            'name' => 'محمد المدرس',
            'email' => 'teacher@school.com',
            'password' => Hash::make('password'),
            'user_type' => 'teacher',
            'school_id' => $school->id,
            'branch_id' => $branch->id,
            'is_active' => true,
            'email_verified_at' => now(),
        ]);
        $teacherUser->assignRole('teacher');

        \App\Models\Teacher::create([
            'user_id' => $teacherUser->id,
            'school_id' => $school->id,
            'branch_id' => $branch->id,
            'employee_id' => 'TCH-001',
            'qualification' => 'ماجستير في التربية',
            'specialization' => 'الرياضيات',
            'joining_date' => '2023-09-01',
        ]);

        // Create Student
        $studentUser = User::create([
            'name' => 'عمر الطالب',
            'email' => 'student@school.com',
            'password' => Hash::make('password'),
            'user_type' => 'student',
            'school_id' => $school->id,
            'branch_id' => $branch->id,
            'is_active' => true,
            'email_verified_at' => now(),
        ]);
        $studentUser->assignRole('student');

        \App\Models\Student::create([
            'user_id' => $studentUser->id,
            'school_id' => $school->id,
            'branch_id' => $branch->id,
            'student_id' => 'STD-2024-001',
            'admission_number' => 'ADM-001',
            'admission_date' => '2024-09-01',
            'status' => 'active',
        ]);

        // Create Parent
        $parentUser = User::create([
            'name' => 'عبدالرحمن ولي الأمر',
            'email' => 'parent@school.com',
            'password' => Hash::make('password'),
            'user_type' => 'parent',
            'school_id' => $school->id,
            'is_active' => true,
            'email_verified_at' => now(),
        ]);
        $parentUser->assignRole('parent');
    }
}
