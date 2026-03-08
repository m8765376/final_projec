const { PrismaClient } = require('@prisma/client');
const bcrypt = require('bcryptjs');

const prisma = new PrismaClient();

async function main() {
  console.log('Seeding database...');

  // Create schools
  const school1 = await prisma.school.create({
    data: {
      name: 'Al-Noor International School',
      nameAr: 'مدرسة النور الدولية',
      code: 'ALNOOR',
      address: '123 Education St, Riyadh',
      phone: '+966-11-1234567',
      email: 'info@alnoor.edu.sa',
      primaryColor: '#1a56db',
      secondaryColor: '#7e3af2',
      settings: JSON.stringify({
        language: 'ar',
        gradeSystem: 'percentage',
        attendanceTracking: true,
        semesterCount: 2,
      }),
    },
  });

  const school2 = await prisma.school.create({
    data: {
      name: 'Al-Faisal Academy',
      nameAr: 'أكاديمية الفيصل',
      code: 'FAISAL',
      address: '456 Knowledge Ave, Jeddah',
      phone: '+966-12-7654321',
      email: 'info@faisal.edu.sa',
      primaryColor: '#047857',
      secondaryColor: '#b45309',
      settings: JSON.stringify({
        language: 'ar',
        gradeSystem: 'gpa',
        attendanceTracking: true,
        semesterCount: 3,
      }),
    },
  });

  const school3 = await prisma.school.create({
    data: {
      name: 'Future Leaders School',
      nameAr: 'مدرسة قادة المستقبل',
      code: 'FUTURE',
      address: '789 Innovation Blvd, Dammam',
      phone: '+966-13-9876543',
      email: 'info@futureleaders.edu.sa',
      primaryColor: '#dc2626',
      secondaryColor: '#4338ca',
      settings: JSON.stringify({
        language: 'en',
        gradeSystem: 'letter',
        attendanceTracking: true,
        semesterCount: 2,
      }),
    },
  });

  // Create super admin
  const superAdminPassword = await bcrypt.hash('admin123', 10);
  await prisma.user.create({
    data: {
      name: 'Super Admin',
      email: 'admin@platform.com',
      password: superAdminPassword,
      role: 'SUPER_ADMIN',
    },
  });

  // Create school admins and teachers for each school
  const password = await bcrypt.hash('password123', 10);

  // School 1 users
  const admin1 = await prisma.user.create({
    data: {
      name: 'Ahmad Al-Rashid',
      email: 'admin@alnoor.edu.sa',
      password,
      role: 'SCHOOL_ADMIN',
      schoolId: school1.id,
    },
  });

  const teacher1a = await prisma.user.create({
    data: {
      name: 'Fatima Hassan',
      email: 'fatima@alnoor.edu.sa',
      password,
      role: 'TEACHER',
      schoolId: school1.id,
    },
  });

  const teacher1b = await prisma.user.create({
    data: {
      name: 'Omar Khalid',
      email: 'omar@alnoor.edu.sa',
      password,
      role: 'TEACHER',
      schoolId: school1.id,
    },
  });

  // School 2 users
  const admin2 = await prisma.user.create({
    data: {
      name: 'Khalid Al-Faisal',
      email: 'admin@faisal.edu.sa',
      password,
      role: 'SCHOOL_ADMIN',
      schoolId: school2.id,
    },
  });

  const teacher2a = await prisma.user.create({
    data: {
      name: 'Aisha Mohammed',
      email: 'aisha@faisal.edu.sa',
      password,
      role: 'TEACHER',
      schoolId: school2.id,
    },
  });

  // School 3 users
  const admin3 = await prisma.user.create({
    data: {
      name: 'Sarah Johnson',
      email: 'admin@futureleaders.edu.sa',
      password,
      role: 'SCHOOL_ADMIN',
      schoolId: school3.id,
    },
  });

  const teacher3a = await prisma.user.create({
    data: {
      name: 'James Wilson',
      email: 'james@futureleaders.edu.sa',
      password,
      role: 'TEACHER',
      schoolId: school3.id,
    },
  });

  // Create classes for School 1
  const class1a = await prisma.class.create({
    data: {
      schoolId: school1.id,
      name: 'الصف الأول - أ',
      grade: 'Grade 1',
      section: 'A',
      teacherId: teacher1a.id,
      academicYear: '2024-2025',
    },
  });

  const class1b = await prisma.class.create({
    data: {
      schoolId: school1.id,
      name: 'الصف الثاني - أ',
      grade: 'Grade 2',
      section: 'A',
      teacherId: teacher1b.id,
      academicYear: '2024-2025',
    },
  });

  // Create classes for School 2
  const class2a = await prisma.class.create({
    data: {
      schoolId: school2.id,
      name: 'الصف الأول - 1',
      grade: 'Grade 1',
      section: '1',
      teacherId: teacher2a.id,
      academicYear: '2024-2025',
    },
  });

  // Create classes for School 3
  const class3a = await prisma.class.create({
    data: {
      schoolId: school3.id,
      name: 'Grade 1 - Section A',
      grade: 'Grade 1',
      section: 'A',
      teacherId: teacher3a.id,
      academicYear: '2024-2025',
    },
  });

  // Create students for School 1
  const students1 = await Promise.all(
    [
      { name: 'Mohammed Ali', nameAr: 'محمد علي', studentNumber: 'ALN-001' },
      { name: 'Sara Ahmed', nameAr: 'سارة أحمد', studentNumber: 'ALN-002' },
      { name: 'Yusuf Ibrahim', nameAr: 'يوسف إبراهيم', studentNumber: 'ALN-003' },
      { name: 'Layla Khalid', nameAr: 'ليلى خالد', studentNumber: 'ALN-004' },
      { name: 'Hassan Omar', nameAr: 'حسن عمر', studentNumber: 'ALN-005' },
    ].map((s) =>
      prisma.student.create({
        data: {
          ...s,
          schoolId: school1.id,
          classId: class1a.id,
          gender: ['Mohammed', 'Yusuf', 'Hassan'].includes(s.name.split(' ')[0]) ? 'MALE' : 'FEMALE',
          guardianName: 'Guardian of ' + s.name,
          guardianPhone: '+966-50-' + Math.floor(1000000 + Math.random() * 9000000),
        },
      })
    )
  );

  // Create students for School 2
  const students2 = await Promise.all(
    [
      { name: 'Nora Faisal', nameAr: 'نورة فيصل', studentNumber: 'FAI-001' },
      { name: 'Abdullah Saad', nameAr: 'عبدالله سعد', studentNumber: 'FAI-002' },
      { name: 'Reem Mansour', nameAr: 'ريم منصور', studentNumber: 'FAI-003' },
    ].map((s) =>
      prisma.student.create({
        data: {
          ...s,
          schoolId: school2.id,
          classId: class2a.id,
          gender: s.name.includes('Abdullah') ? 'MALE' : 'FEMALE',
          guardianName: 'Guardian of ' + s.name,
          guardianPhone: '+966-50-' + Math.floor(1000000 + Math.random() * 9000000),
        },
      })
    )
  );

  // Create subjects for School 1
  const math1 = await prisma.subject.create({
    data: {
      schoolId: school1.id,
      name: 'Mathematics',
      nameAr: 'الرياضيات',
      code: 'MATH101',
      classId: class1a.id,
      teacherId: teacher1a.id,
    },
  });

  const arabic1 = await prisma.subject.create({
    data: {
      schoolId: school1.id,
      name: 'Arabic Language',
      nameAr: 'اللغة العربية',
      code: 'ARB101',
      classId: class1a.id,
      teacherId: teacher1b.id,
    },
  });

  // Create subjects for School 2
  await prisma.subject.create({
    data: {
      schoolId: school2.id,
      name: 'Science',
      nameAr: 'العلوم',
      code: 'SCI101',
      classId: class2a.id,
      teacherId: teacher2a.id,
    },
  });

  // Create grades for School 1 students
  for (const student of students1) {
    await prisma.grade.create({
      data: {
        schoolId: school1.id,
        studentId: student.id,
        subjectId: math1.id,
        score: Math.floor(60 + Math.random() * 40),
        maxScore: 100,
        examType: 'MIDTERM',
        semester: 'First',
      },
    });
    await prisma.grade.create({
      data: {
        schoolId: school1.id,
        studentId: student.id,
        subjectId: arabic1.id,
        score: Math.floor(60 + Math.random() * 40),
        maxScore: 100,
        examType: 'MIDTERM',
        semester: 'First',
      },
    });
  }

  // Create attendance records
  const today = new Date();
  for (const student of students1) {
    await prisma.attendance.create({
      data: {
        schoolId: school1.id,
        studentId: student.id,
        date: today,
        status: Math.random() > 0.2 ? 'PRESENT' : 'ABSENT',
      },
    });
  }

  // Create announcements
  await prisma.announcement.create({
    data: {
      schoolId: school1.id,
      title: 'Welcome to the New Academic Year',
      content: 'We are pleased to welcome all students and staff to the new academic year 2024-2025. We wish everyone a successful and productive year.',
      priority: 'HIGH',
    },
  });

  await prisma.announcement.create({
    data: {
      schoolId: school2.id,
      title: 'Parent-Teacher Meeting',
      content: 'A parent-teacher meeting will be held next Thursday. All parents are encouraged to attend.',
      priority: 'NORMAL',
    },
  });

  console.log('Seed data created successfully!');
  console.log('---');
  console.log('Login credentials:');
  console.log('Super Admin: admin@platform.com / admin123');
  console.log('School 1 Admin: admin@alnoor.edu.sa / password123');
  console.log('School 2 Admin: admin@faisal.edu.sa / password123');
  console.log('School 3 Admin: admin@futureleaders.edu.sa / password123');
}

main()
  .catch((e) => {
    console.error(e);
    process.exit(1);
  })
  .finally(async () => {
    await prisma.$disconnect();
  });
