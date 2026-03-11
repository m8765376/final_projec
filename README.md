# EduManager - School Management Platform

A comprehensive, multi-school management platform built with Laravel. This system manages all operations for private schools and their branches within a single platform.

## Features

### Core Systems
- **Multi-School System** - Register and manage multiple schools with complete data isolation
- **Branch Management** - Create and manage multiple branches per school
- **Role-Based Access Control** - 6 user roles: Super Admin, School Admin, Branch Manager, Teacher, Student, Parent

### Academic Management
- **Student Management** - Full CRUD with profiles, enrollment, and parent linking
- **Teacher Management** - Teacher profiles, subject/class assignments
- **Class Management** - Create classes, assign students and teachers
- **Subject Management** - Subject catalog per school

### Operations
- **Attendance System** - Daily attendance with QR code support
- **Grading System** - Grade entry, GPA calculation, letter grades
- **Assignment System** - Create assignments, student submissions, grading
- **Online Exams** - Question bank, auto-grading, multiple question types
- **Fee Management** - Invoices, payments, tracking, reports

### Communication
- **Messaging System** - Internal messaging between users
- **Notifications** - Real-time notification system

### Analytics & AI
- **Reports** - Attendance, grades, students, branches with Chart.js
- **AI Insights** - Student performance analysis, attendance alerts, recommendations
- **AI Assistant** - Dashboard-integrated intelligent assistant

### Honor Roll
- **Top Students** - Auto-generate top 10 per class
- **PDF Certificates** - Printable honor certificates

## Tech Stack

| Layer | Technology |
|-------|-----------|
| Backend | Laravel 11 |
| Frontend | Blade Templates, TailwindCSS, Alpine.js |
| Database | MySQL |
| Charts | Chart.js |
| Icons | Font Awesome 6 |
| Auth | Laravel Breeze (custom) |
| Permissions | Spatie Laravel Permission |
| Architecture | MVC + Service Layer + Repository Pattern |

## Installation (XAMPP)

### Prerequisites
- PHP 8.2+
- Composer
- MySQL 8.0+
- XAMPP (or any PHP development environment)

### Step 1: Clone the Repository
```bash
git clone https://github.com/m8765376/final_projec.git
cd final_projec
```

### Step 2: Install Dependencies
```bash
composer install
```

### Step 3: Configure Environment
```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env` and set your database credentials:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=school_management
DB_USERNAME=root
DB_PASSWORD=
```

### Step 4: Create Database
Open phpMyAdmin or MySQL CLI and create the database:
```sql
CREATE DATABASE school_management CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### Step 5: Run Migrations and Seed
```bash
php artisan migrate
php artisan db:seed
```

### Step 6: Create Storage Link
```bash
php artisan storage:link
```

### Step 7: Start the Server
```bash
php artisan serve
```

Visit: **http://localhost:8000**

## Demo Accounts

| Role | Email | Password |
|------|-------|----------|
| Super Admin | admin@edumanager.com | password |
| School Admin | school@demo.com | password |
| Branch Manager | manager@demo.com | password |
| Teacher | teacher@demo.com | password |
| Student | student1@demo.com | password |
| Parent | parent1@demo.com | password |

## Project Structure

```
app/
  Http/
    Controllers/     # All controllers (Dashboard, School, Student, etc.)
    Middleware/       # CheckRole, SchoolAccess, BranchAccess
    Requests/         # Form request validation
  Models/             # Eloquent models with relationships
  Providers/          # Service providers
  Repositories/       # Repository pattern implementation
  Services/           # Business logic services (AI, Grades, Payments, etc.)
bootstrap/
config/               # App, auth, database, permission configs
database/
  migrations/         # All database migrations (20+ tables)
  seeders/            # DatabaseSeeder with demo data
public/               # Public entry point
resources/
  views/
    layouts/          # App layout, sidebar, header
    auth/             # Login page
    dashboard/        # Role-specific dashboards (6 dashboards)
    schools/          # School CRUD views
    branches/         # Branch CRUD views
    students/         # Student CRUD views
    teachers/         # Teacher CRUD views
    classes/          # Class CRUD views
    subjects/         # Subject CRUD views
    attendance/       # Attendance, QR scan
    grades/           # Grades entry, reports
    assignments/      # Assignment CRUD, submissions
    exams/            # Exam CRUD, questions, take exam, results
    payments/         # Invoice management
    messages/         # Messaging system
    honor/            # Honor roll, certificates
    reports/          # Reports with charts
    ai/               # AI insights, assistant
routes/
  web.php             # All web routes
  api.php             # API routes
```

## Database Tables

| Table | Description |
|-------|-------------|
| users | All system users |
| schools | Registered schools |
| branches | School branches |
| academic_years | Academic year periods |
| subjects | Course subjects |
| classes | School classes/sections |
| teachers | Teacher profiles |
| teacher_subject | Teacher-subject pivot |
| class_teacher | Class-teacher pivot |
| parents | Parent profiles |
| students | Student profiles |
| attendances | Daily attendance records |
| grade_categories | Grade types (midterm, final, etc.) |
| grades | Student grades |
| assignments | Teacher assignments |
| assignment_submissions | Student submissions |
| exams | Online exams |
| questions | Exam questions |
| exam_results | Student exam results |
| exam_answers | Individual question answers |
| messages | Internal messages |
| notifications | System notifications |
| fee_structures | Fee templates |
| payments | Payment records/invoices |
| honor_students | Honor roll records |
| certificates | Generated certificates |
| activity_logs | System activity log |
| ai_insights | AI-generated insights |

## Security Features

- Password Hashing (bcrypt)
- CSRF Protection (all forms)
- XSS Protection (Blade auto-escaping)
- SQL Injection Protection (Eloquent ORM)
- Role-based middleware
- School data isolation
- Activity logging

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
