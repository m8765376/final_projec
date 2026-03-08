<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            // School management
            'manage_schools', 'view_schools',
            // Branch management
            'manage_branches', 'view_branches',
            // User management
            'manage_users', 'view_users',
            // Student management
            'manage_students', 'view_students', 'view_own_student',
            // Teacher management
            'manage_teachers', 'view_teachers',
            // Class management
            'manage_classes', 'view_classes',
            // Subject management
            'manage_subjects', 'view_subjects',
            // Attendance
            'manage_attendance', 'view_attendance', 'view_own_attendance',
            // Grades
            'manage_grades', 'view_grades', 'view_own_grades',
            // Assignments
            'manage_assignments', 'view_assignments', 'submit_assignments',
            // Exams
            'manage_exams', 'view_exams', 'take_exams',
            // Payments
            'manage_payments', 'view_payments', 'view_own_payments',
            // Messages
            'send_messages', 'view_messages',
            // Announcements
            'manage_announcements', 'view_announcements',
            // Certificates
            'manage_certificates', 'view_certificates',
            // Reports
            'view_reports', 'export_reports',
            // Settings
            'manage_settings',
            // Activities
            'manage_activities', 'view_activities',
            // Videos & Live Classes
            'manage_videos', 'view_videos', 'manage_live_classes', 'view_live_classes',
            // AI Features
            'use_ai_features',
            // File uploads
            'upload_files', 'view_files',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        // Super Admin - all permissions
        $superAdmin = Role::firstOrCreate(['name' => 'super_admin', 'guard_name' => 'web']);
        $superAdmin->givePermissionTo(Permission::all());

        // School Admin
        $schoolAdmin = Role::firstOrCreate(['name' => 'school_admin', 'guard_name' => 'web']);
        $schoolAdmin->givePermissionTo([
            'view_schools', 'manage_branches', 'view_branches', 'manage_users', 'view_users',
            'manage_students', 'view_students', 'manage_teachers', 'view_teachers',
            'manage_classes', 'view_classes', 'manage_subjects', 'view_subjects',
            'manage_attendance', 'view_attendance', 'manage_grades', 'view_grades',
            'manage_assignments', 'view_assignments', 'manage_exams', 'view_exams',
            'manage_payments', 'view_payments', 'send_messages', 'view_messages',
            'manage_announcements', 'view_announcements', 'manage_certificates', 'view_certificates',
            'view_reports', 'export_reports', 'manage_settings', 'manage_activities', 'view_activities',
            'manage_videos', 'view_videos', 'manage_live_classes', 'view_live_classes',
            'use_ai_features', 'upload_files', 'view_files',
        ]);

        // Branch Admin
        $branchAdmin = Role::firstOrCreate(['name' => 'branch_admin', 'guard_name' => 'web']);
        $branchAdmin->givePermissionTo([
            'view_branches', 'manage_users', 'view_users',
            'manage_students', 'view_students', 'manage_teachers', 'view_teachers',
            'manage_classes', 'view_classes', 'manage_subjects', 'view_subjects',
            'manage_attendance', 'view_attendance', 'manage_grades', 'view_grades',
            'manage_assignments', 'view_assignments', 'manage_exams', 'view_exams',
            'manage_payments', 'view_payments', 'send_messages', 'view_messages',
            'manage_announcements', 'view_announcements', 'manage_certificates', 'view_certificates',
            'view_reports', 'manage_activities', 'view_activities',
            'manage_videos', 'view_videos', 'manage_live_classes', 'view_live_classes',
            'upload_files', 'view_files',
        ]);

        // Teacher
        $teacher = Role::firstOrCreate(['name' => 'teacher', 'guard_name' => 'web']);
        $teacher->givePermissionTo([
            'view_students', 'view_classes', 'view_subjects',
            'manage_attendance', 'view_attendance',
            'manage_grades', 'view_grades',
            'manage_assignments', 'view_assignments',
            'manage_exams', 'view_exams',
            'send_messages', 'view_messages',
            'view_announcements',
            'manage_videos', 'view_videos', 'manage_live_classes', 'view_live_classes',
            'upload_files', 'view_files',
        ]);

        // Student
        $student = Role::firstOrCreate(['name' => 'student', 'guard_name' => 'web']);
        $student->givePermissionTo([
            'view_own_student', 'view_classes', 'view_subjects',
            'view_own_attendance', 'view_own_grades',
            'view_assignments', 'submit_assignments',
            'view_exams', 'take_exams',
            'view_own_payments',
            'send_messages', 'view_messages',
            'view_announcements', 'view_certificates',
            'view_activities', 'view_videos', 'view_live_classes',
            'upload_files', 'view_files',
        ]);

        // Parent
        $parent = Role::firstOrCreate(['name' => 'parent', 'guard_name' => 'web']);
        $parent->givePermissionTo([
            'view_own_student', 'view_own_attendance', 'view_own_grades',
            'view_own_payments', 'view_assignments',
            'send_messages', 'view_messages',
            'view_announcements', 'view_certificates',
            'view_activities', 'view_files',
        ]);
    }
}
