# School Management Platform - منصة إدارة المدارس

A multi-tenant school management platform that unifies multiple schools under one system while giving each school its own independent configuration, branding, and data isolation.

## Features

### Multi-Tenant Architecture
- Each school operates independently with isolated data
- Custom branding (colors, logo) per school
- Custom settings per school (grading system, language, semesters)
- Role-based access control (Super Admin, School Admin, Teacher, Student)

### Core Modules
- **School Management**: Create and manage multiple schools from a central dashboard
- **User Management**: Manage admins, teachers, and students per school
- **Student Management**: Full student profiles with guardian information
- **Class Management**: Classes with grade levels, sections, and assigned teachers
- **Subject Management**: Subjects linked to classes and teachers
- **Grade Management**: Record and track student grades with multiple exam types
- **Attendance Tracking**: Daily attendance with bulk recording per class
- **Announcements**: School-wide announcements with priority levels
- **Dashboard**: Real-time statistics for both platform and school levels

### User Roles
| Role | Scope | Capabilities |
|------|-------|-------------|
| Super Admin | Platform-wide | Manage all schools, users, and platform settings |
| School Admin | Single school | Manage school settings, users, students, classes |
| Teacher | Single school | Manage students, grades, attendance |

## Tech Stack

### Backend
- **Runtime**: Node.js with Express.js
- **Database**: SQLite (via Prisma ORM)
- **Authentication**: JWT (JSON Web Tokens)
- **Validation**: express-validator

### Frontend
- **Framework**: React 18 with Vite
- **Styling**: Tailwind CSS
- **Routing**: React Router v6
- **HTTP Client**: Axios
- **Icons**: Lucide React
- **Language**: Arabic (RTL) with English support

## Project Structure

```
├── backend/
│   ├── prisma/
│   │   └── schema.prisma          # Database schema
│   ├── src/
│   │   ├── index.js               # Express server entry
│   │   ├── seed.js                # Database seed data
│   │   ├── middleware/
│   │   │   └── auth.js            # JWT auth & tenant isolation
│   │   └── routes/
│   │       ├── auth.js            # Login, profile
│   │       ├── schools.js         # School CRUD
│   │       ├── users.js           # User management
│   │       ├── students.js        # Student management
│   │       ├── classes.js         # Class management
│   │       ├── subjects.js        # Subject management
│   │       ├── grades.js          # Grade management
│   │       ├── attendance.js      # Attendance tracking
│   │       ├── announcements.js   # Announcements
│   │       └── dashboard.js       # Statistics
│   └── package.json
├── frontend/
│   ├── src/
│   │   ├── main.jsx               # App entry
│   │   ├── App.jsx                # Router setup
│   │   ├── api/client.js          # API client
│   │   ├── context/AuthContext.jsx # Auth state
│   │   ├── components/
│   │   │   └── Layout.jsx         # Main layout with sidebar
│   │   └── pages/
│   │       ├── Login.jsx
│   │       ├── Dashboard.jsx
│   │       ├── Schools.jsx
│   │       ├── Students.jsx
│   │       ├── Classes.jsx
│   │       ├── Subjects.jsx
│   │       ├── Grades.jsx
│   │       ├── Attendance.jsx
│   │       ├── Users.jsx
│   │       ├── Announcements.jsx
│   │       └── SchoolSettings.jsx
│   └── package.json
└── README.md
```

## Getting Started

### Prerequisites
- Node.js 18+
- npm or yarn

### Backend Setup

```bash
cd backend
npm install
npx prisma db push
npm run db:seed
npm start
```

The API server runs on `http://localhost:3001`

### Frontend Setup

```bash
cd frontend
npm install
npm run dev
```

The frontend runs on `http://localhost:3000`

### Demo Credentials

| Role | Email | Password |
|------|-------|----------|
| Super Admin | admin@platform.com | admin123 |
| School Admin (Al-Noor) | admin@alnoor.edu.sa | password123 |
| School Admin (Al-Faisal) | admin@faisal.edu.sa | password123 |
| School Admin (Future Leaders) | admin@futureleaders.edu.sa | password123 |
| Teacher | fatima@alnoor.edu.sa | password123 |

## API Endpoints

### Authentication
- `POST /api/auth/login` - Login
- `GET /api/auth/me` - Get current user
- `PUT /api/auth/change-password` - Change password

### Schools (Super Admin)
- `GET /api/schools` - List all schools
- `POST /api/schools` - Create school
- `PUT /api/schools/:id` - Update school
- `DELETE /api/schools/:id` - Delete school

### Users
- `GET /api/users` - List users (filtered by school)
- `POST /api/users` - Create user
- `PUT /api/users/:id` - Update user
- `DELETE /api/users/:id` - Delete user

### Students
- `GET /api/students` - List students
- `GET /api/students/:id` - Get student details
- `POST /api/students` - Create student
- `PUT /api/students/:id` - Update student
- `DELETE /api/students/:id` - Delete student

### Classes
- `GET /api/classes` - List classes
- `GET /api/classes/:id` - Get class with students
- `POST /api/classes` - Create class
- `PUT /api/classes/:id` - Update class
- `DELETE /api/classes/:id` - Delete class

### Subjects
- `GET /api/subjects` - List subjects
- `POST /api/subjects` - Create subject
- `PUT /api/subjects/:id` - Update subject
- `DELETE /api/subjects/:id` - Delete subject

### Grades
- `GET /api/grades` - List grades
- `POST /api/grades` - Create grade
- `POST /api/grades/bulk` - Bulk create grades
- `PUT /api/grades/:id` - Update grade
- `DELETE /api/grades/:id` - Delete grade

### Attendance
- `GET /api/attendance` - List attendance records
- `POST /api/attendance` - Record attendance
- `POST /api/attendance/bulk` - Bulk record attendance

### Announcements
- `GET /api/announcements` - List announcements
- `POST /api/announcements` - Create announcement
- `PUT /api/announcements/:id` - Update announcement
- `DELETE /api/announcements/:id` - Delete announcement

### Dashboard
- `GET /api/dashboard/stats` - Get dashboard statistics

## Multi-Tenancy Design

The platform implements **row-level multi-tenancy** where:

1. Every data record includes a `schoolId` foreign key
2. The `tenantIsolation` middleware automatically filters data by the user's school
3. Super Admins bypass tenant isolation to manage all schools
4. School Admins and Teachers can only access their own school's data
5. Each school can customize its own:
   - Branding colors
   - Grade system (percentage, GPA, letter)
   - Number of semesters
   - Language preference
   - And more through the settings JSON field
