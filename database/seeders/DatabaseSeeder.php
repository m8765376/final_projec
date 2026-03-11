<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\School;
use App\Models\Branch;
use App\Models\AcademicYear;
use App\Models\Subject;
use App\Models\SchoolClass;
use App\Models\Teacher;
use App\Models\Student;
use App\Models\ParentModel;
use App\Models\GradeCategory;
use App\Models\FeeStructure;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create Roles
        $roles = ['super_admin', 'school_admin', 'branch_manager', 'teacher', 'student', 'parent'];
        foreach ($roles as $role) {
            Role::firstOrCreate(['name' => $role, 'guard_name' => 'web']);
        }

        // Create Permissions
        $permissions = [
            'manage_schools', 'manage_branches', 'manage_users',
            'manage_students', 'manage_teachers', 'manage_classes',
            'manage_subjects', 'manage_attendance', 'manage_grades',
            'manage_assignments', 'manage_exams', 'manage_payments',
            'manage_messages', 'view_reports', 'manage_ai',
        ];
        foreach ($permissions as $perm) {
            Permission::firstOrCreate(['name' => $perm, 'guard_name' => 'web']);
        }

        // Assign permissions to roles
        Role::findByName('super_admin')->givePermissionTo(Permission::all());
        Role::findByName('school_admin')->givePermissionTo([
            'manage_branches', 'manage_users', 'manage_students', 'manage_teachers',
            'manage_classes', 'manage_subjects', 'manage_attendance', 'manage_grades',
            'manage_assignments', 'manage_exams', 'manage_payments', 'manage_messages',
            'view_reports', 'manage_ai',
        ]);
        Role::findByName('branch_manager')->givePermissionTo([
            'manage_students', 'manage_teachers', 'manage_classes',
            'manage_attendance', 'manage_grades', 'manage_payments', 'view_reports',
        ]);
        Role::findByName('teacher')->givePermissionTo([
            'manage_attendance', 'manage_grades', 'manage_assignments', 'manage_exams', 'manage_messages',
        ]);
        Role::findByName('student')->givePermissionTo(['manage_messages']);
        Role::findByName('parent')->givePermissionTo(['manage_messages']);

        // ====== SUPER ADMIN ======
        $superAdmin = User::create([
            'name' => 'System Administrator',
            'email' => 'admin@edumanager.com',
            'password' => Hash::make('password'),
            'status' => 'active',
        ]);
        $superAdmin->assignRole('super_admin');

        // ====== SCHOOL ======
        $school = School::create([
            'name' => 'Al-Noor International School',
            'name_ar' => 'مدرسة النور العالمية',
            'email' => 'info@alnoor-school.com',
            'phone' => '+966501234567',
            'address' => '123 King Fahd Road',
            'city' => 'Riyadh',
            'country' => 'Saudi Arabia',
            'type' => 'private',
            'status' => 'active',
            'description' => 'A leading international school providing quality education.',
        ]);

        // Academic Year
        $academicYear = AcademicYear::create([
            'school_id' => $school->id,
            'name' => '2024-2025',
            'start_date' => '2024-09-01',
            'end_date' => '2025-06-30',
            'is_current' => true,
        ]);

        // Branches
        $mainBranch = Branch::create([
            'school_id' => $school->id,
            'name' => 'Main Campus',
            'name_ar' => 'الحرم الرئيسي',
            'email' => 'main@alnoor-school.com',
            'phone' => '+966501234568',
            'address' => '123 King Fahd Road',
            'city' => 'Riyadh',
            'status' => 'active',
        ]);

        $northBranch = Branch::create([
            'school_id' => $school->id,
            'name' => 'North Branch',
            'name_ar' => 'الفرع الشمالي',
            'email' => 'north@alnoor-school.com',
            'city' => 'Riyadh',
            'status' => 'active',
        ]);

        // School Admin
        $schoolAdmin = User::create([
            'name' => 'Ahmad Al-Rashid',
            'email' => 'school@demo.com',
            'password' => Hash::make('password'),
            'school_id' => $school->id,
            'status' => 'active',
        ]);
        $schoolAdmin->assignRole('school_admin');

        // Branch Manager
        $branchManager = User::create([
            'name' => 'Khalid Al-Harbi',
            'email' => 'manager@demo.com',
            'password' => Hash::make('password'),
            'school_id' => $school->id,
            'branch_id' => $mainBranch->id,
            'status' => 'active',
        ]);
        $branchManager->assignRole('branch_manager');
        $mainBranch->update(['manager_id' => $branchManager->id]);

        // Subjects
        $subjects = [];
        $subjectNames = ['Mathematics', 'Arabic Language', 'English Language', 'Science', 'Islamic Studies', 'Social Studies', 'Computer Science', 'Physical Education'];
        foreach ($subjectNames as $name) {
            $subjects[] = Subject::create([
                'school_id' => $school->id,
                'name' => $name,
                'code' => strtoupper(substr($name, 0, 4)),
                'status' => 'active',
            ]);
        }

        // Grade Categories
        foreach (['Midterm', 'Final', 'Quiz', 'Assignment'] as $catName) {
            GradeCategory::create(['school_id' => $school->id, 'name' => $catName, 'weight' => 25]);
        }

        // Fee Structure
        FeeStructure::create([
            'school_id' => $school->id,
            'academic_year_id' => $academicYear->id,
            'name' => 'Annual Tuition Fee',
            'amount' => 25000,
            'frequency' => 'annual',
        ]);
        FeeStructure::create([
            'school_id' => $school->id,
            'academic_year_id' => $academicYear->id,
            'name' => 'Monthly Fee',
            'amount' => 2500,
            'frequency' => 'monthly',
        ]);

        // Classes
        $classes = [];
        $classNames = ['Grade 1-A', 'Grade 1-B', 'Grade 2-A', 'Grade 3-A', 'Grade 4-A'];
        foreach ($classNames as $i => $className) {
            $classes[] = SchoolClass::create([
                'school_id' => $school->id,
                'branch_id' => $i < 3 ? $mainBranch->id : $northBranch->id,
                'academic_year_id' => $academicYear->id,
                'name' => $className,
                'section' => substr($className, -1),
                'grade_level' => intval(substr($className, 6, 1)),
                'capacity' => 30,
                'room_number' => 'R' . ($i + 101),
                'status' => 'active',
            ]);
        }

        // Teachers
        $teacherData = [
            ['name' => 'Fatima Al-Zahra', 'email' => 'teacher@demo.com', 'spec' => 'Mathematics'],
            ['name' => 'Mohammed Al-Saud', 'email' => 'teacher2@demo.com', 'spec' => 'Science'],
            ['name' => 'Sara Al-Otaibi', 'email' => 'teacher3@demo.com', 'spec' => 'English Language'],
            ['name' => 'Ali Al-Qahtani', 'email' => 'teacher4@demo.com', 'spec' => 'Arabic Language'],
        ];

        $teacherModels = [];
        foreach ($teacherData as $i => $td) {
            $tUser = User::create([
                'name' => $td['name'],
                'email' => $td['email'],
                'password' => Hash::make('password'),
                'school_id' => $school->id,
                'branch_id' => $mainBranch->id,
                'status' => 'active',
            ]);
            $tUser->assignRole('teacher');

            $teacher = Teacher::create([
                'user_id' => $tUser->id,
                'school_id' => $school->id,
                'branch_id' => $mainBranch->id,
                'specialization' => $td['spec'],
                'qualification' => 'Master Degree',
                'join_date' => '2023-09-01',
                'salary' => 8000 + ($i * 500),
                'status' => 'active',
            ]);

            // Assign subjects and classes
            if (isset($subjects[$i])) {
                $teacher->subjects()->attach($subjects[$i]->id);
            }
            if (isset($classes[$i])) {
                $teacher->classes()->attach($classes[$i]->id, [
                    'subject_id' => $subjects[$i]->id ?? null,
                    'is_class_teacher' => true,
                ]);
            }

            $teacherModels[] = $teacher;
        }

        // Parents and Students
        $studentNames = [
            'Omar Al-Faisal', 'Noura Al-Rashid', 'Yusuf Al-Harbi', 'Lama Al-Otaibi',
            'Hassan Al-Qahtani', 'Reem Al-Saud', 'Zaid Al-Dossary', 'Haya Al-Shamrani',
            'Sultan Al-Ghamdi', 'Maha Al-Zahrani', 'Abdullah Al-Maliki', 'Dana Al-Shehri',
            'Faisal Al-Mutairi', 'Amal Al-Harthy', 'Tariq Al-Amri',
        ];

        foreach ($studentNames as $j => $sName) {
            // Create parent
            $parentUser = User::create([
                'name' => 'Parent of ' . $sName,
                'email' => 'parent' . ($j + 1) . '@demo.com',
                'password' => Hash::make('password'),
                'school_id' => $school->id,
                'status' => 'active',
            ]);
            $parentUser->assignRole('parent');

            $parent = ParentModel::create([
                'user_id' => $parentUser->id,
                'school_id' => $school->id,
                'occupation' => ['Engineer', 'Doctor', 'Teacher', 'Business'][$j % 4],
            ]);

            // Create student
            $classIndex = $j % count($classes);
            $studentUser = User::create([
                'name' => $sName,
                'email' => 'student' . ($j + 1) . '@demo.com',
                'password' => Hash::make('password'),
                'school_id' => $school->id,
                'branch_id' => $classes[$classIndex]->branch_id,
                'status' => 'active',
            ]);
            $studentUser->assignRole('student');

            Student::create([
                'user_id' => $studentUser->id,
                'school_id' => $school->id,
                'branch_id' => $classes[$classIndex]->branch_id,
                'class_id' => $classes[$classIndex]->id,
                'parent_id' => $parent->id,
                'student_id' => 'STD-001-' . str_pad($j + 1, 5, '0', STR_PAD_LEFT),
                'date_of_birth' => now()->subYears(rand(6, 12))->subDays(rand(1, 365)),
                'gender' => $j % 2 === 0 ? 'male' : 'female',
                'admission_date' => '2024-09-01',
                'status' => 'active',
                'qr_code' => \Illuminate\Support\Str::uuid()->toString(),
            ]);
        }

        $this->command->info('Database seeded successfully!');
        $this->command->info('');
        $this->command->info('Demo Accounts:');
        $this->command->info('  Super Admin: admin@edumanager.com / password');
        $this->command->info('  School Admin: school@demo.com / password');
        $this->command->info('  Branch Manager: manager@demo.com / password');
        $this->command->info('  Teacher: teacher@demo.com / password');
        $this->command->info('  Student: student1@demo.com / password');
        $this->command->info('  Parent: parent1@demo.com / password');
    }
}
