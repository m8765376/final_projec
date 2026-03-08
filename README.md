# School Management System (SchoolMS)

## نظام إدارة المدارس المتكامل - منصة SaaS متعددة المدارس

A comprehensive Multi-Tenant School Management System built with **Laravel 10**, **MySQL**, **Bootstrap 5 RTL**, and **Chart.js**. Supports Arabic RTL interface with full CRUD operations, role-based access control, AI analytics, QR attendance, online exams, and more.

---

## Features

### Core Features
- **Multi-Tenant SaaS**: Support for multiple schools and branches
- **Role-Based Access Control**: 6 user types with granular permissions
  - Super Admin (مدير النظام)
  - School Admin (مدير المدرسة)
  - Branch Admin (مدير الفرع)
  - Teacher (المدرس)
  - Student (الطالب)
  - Parent (ولي الأمر)
- **Professional Dashboards**: Unique dashboard per user type with statistics and charts
- **Complete CRUD**: For students, teachers, classes, subjects, assignments, exams, payments, messages

### Academic Features
- **Student Management**: Full lifecycle management with profiles, enrollment, and status tracking
- **Teacher Management**: Employee profiles, qualifications, assignments
- **Class Management**: Grades, sections, capacity, room assignments
- **Subject Management**: Required/elective subjects with credit hours
- **Grade Management**: Multi-term grading (midterm, final, homework, participation)
- **Attendance System**: Manual + QR Code attendance with real-time tracking

### Smart Attendance (QR Code)
- QR code generated for each student
- Scan-to-attend functionality
- Automatic absent notifications to parents
- Attendance reports and analytics

### Online Exams
- Multiple question types: MCQ, True/False, Short Answer, Essay, Fill in the Blank
- Auto-grading for objective questions
- Timer with auto-submit
- Question shuffling
- Multiple attempts support
- Instant results display

### Assignments & Homework
- File upload support
- Due date tracking
- Student submissions with grading
- Teacher feedback

### Financial Management
- Fee structures with multiple frequencies
- Invoice generation with unique numbers
- Payment recording (cash, bank, card, online)
- Installment support
- Financial reports and analytics

### Honor Roll & Certificates
- Automatic top-10 calculation per class
- PDF-ready honor certificates
- GPA calculation
- Printable certificate view

### AI-Powered Analytics
- Student performance analysis
- Personalized study plan generation
- Lesson summarization (with OpenAI API support)
- Weak student detection with auto-alerts

### Communication
- Internal messaging system with inbox/sent
- Reply threads
- File attachments
- Announcements with target audience
- Notification system

### Reports & Analytics
- Attendance reports with charts
- Grade distribution reports
- Financial reports with monthly trends
- Student demographics reports

### Security
- Password hashing (bcrypt)
- CSRF protection on all forms
- SQL injection protection (Eloquent ORM)
- XSS protection (Blade auto-escaping)
- Activity logging middleware
- Session management
- API authentication with Sanctum

---

## Tech Stack

| Component | Technology |
|-----------|-----------|
| Backend | PHP 8.1+ / Laravel 10 |
| Database | MySQL 8.0 |
| Frontend | Bootstrap 5 RTL, Blade Templates |
| Charts | Chart.js 4 |
| Icons | Font Awesome 6 |
| Fonts | Google Fonts (Tajawal) |
| Auth | Laravel Sanctum + Spatie Permission |
| PDF | DomPDF (barryvdh/laravel-dompdf) |
| QR Code | SimpleSoftwareIO/SimpleQrCode |
| Excel | Maatwebsite/Excel |

---

## Database Schema

The system includes 30+ database tables:

| Table | Description |
|-------|-------------|
| schools | Multi-tenant school records |
| branches | School branches |
| users | All system users |
| roles / permissions | RBAC tables (Spatie) |
| students | Student profiles |
| teachers | Teacher profiles |
| student_parent | Parent profiles |
| academic_years | Academic year definitions |
| classes | Class/grade definitions |
| subjects | Subject catalog |
| class_subject | Class-subject assignments |
| attendances | Student attendance records |
| teacher_attendances | Teacher attendance |
| grades | Student grades |
| assignments | Homework/assignments |
| assignment_submissions | Student submissions |
| exams | Exam definitions |
| exam_questions | Question bank |
| exam_attempts | Student exam attempts |
| exam_answers | Student answers |
| fee_structures | Fee definitions |
| payments | Payment invoices |
| payment_installments | Installment records |
| messages | Internal messages |
| notifications | System notifications |
| announcements | School announcements |
| certificates | Student certificates |
| honor_students | Honor roll records |
| activities | School activities |
| videos | Educational videos |
| live_classes | Live class sessions |
| file_uploads | File upload records |
| activity_logs | User activity tracking |

---

## Installation Guide (XAMPP)

### Prerequisites
- XAMPP with PHP 8.1+ and MySQL
- Composer (https://getcomposer.org)
- Git

### Step 1: Clone the Repository
```bash
git clone https://github.com/m8765376/final_projec.git
cd final_projec
```

### Step 2: Install Dependencies
```bash
composer install
```

### Step 3: Environment Setup
```bash
cp .env.example .env
php artisan key:generate
```

### Step 4: Configure Database
Edit `.env` file:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=school_management
DB_USERNAME=root
DB_PASSWORD=
```

### Step 5: Create Database
Open phpMyAdmin (http://localhost/phpmyadmin) and create database:
```sql
CREATE DATABASE school_management CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### Step 6: Run Migrations & Seeders
```bash
php artisan migrate
php artisan db:seed
```

### Step 7: Create Storage Link
```bash
php artisan storage:link
```

### Step 8: Start the Server
```bash
php artisan serve
```

Visit: **http://localhost:8000**

---

## Demo Accounts

| Role | Email | Password |
|------|-------|----------|
| Super Admin | admin@school.com | password |
| School Admin | school@school.com | password |
| Branch Admin | branch@school.com | password |
| Teacher | teacher@school.com | password |
| Student | student@school.com | password |
| Parent | parent@school.com | password |

---

## Project Structure

```
├── app/
│   ├── Console/Kernel.php
│   ├── Exceptions/Handler.php
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Auth/LoginController.php
│   │   │   ├── DashboardController.php
│   │   │   ├── StudentController.php
│   │   │   ├── TeacherController.php
│   │   │   ├── ClassController.php
│   │   │   ├── SubjectController.php
│   │   │   ├── AttendanceController.php
│   │   │   ├── GradeController.php
│   │   │   ├── AssignmentController.php
│   │   │   ├── ExamController.php
│   │   │   ├── PaymentController.php
│   │   │   ├── MessageController.php
│   │   │   ├── HonorController.php
│   │   │   ├── ReportController.php
│   │   │   └── AIController.php
│   │   ├── Kernel.php
│   │   └── Middleware/
│   ├── Models/ (22 models)
│   └── Providers/
├── config/
├── database/
│   ├── migrations/ (16 migration files)
│   └── seeders/
├── public/
├── resources/views/
│   ├── layouts/app.blade.php
│   ├── auth/login.blade.php
│   ├── dashboard/ (6 dashboard views)
│   ├── students/ (4 CRUD views)
│   ├── teachers/ (4 CRUD views)
│   ├── classes/ (4 CRUD views)
│   ├── subjects/ (3 CRUD views)
│   ├── attendance/ (3 views)
│   ├── grades/ (3 views)
│   ├── assignments/ (4 views)
│   ├── exams/ (6 views)
│   ├── payments/ (3 views)
│   ├── messages/ (5 views)
│   ├── honor/ (2 views)
│   ├── reports/ (5 views)
│   └── ai/ (4 views)
└── routes/
    ├── web.php
    └── api.php
```

---

## AI Features Setup (Optional)

To enable AI-powered lesson summarization, add your OpenAI API key to `.env`:
```
AI_API_KEY=your-openai-api-key-here
AI_MODEL=gpt-3.5-turbo
```

The system works without an API key using local analysis algorithms.

---

## License

MIT License
