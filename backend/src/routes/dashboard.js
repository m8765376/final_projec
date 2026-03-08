const express = require('express');
const { PrismaClient } = require('@prisma/client');
const { authenticate, tenantIsolation } = require('../middleware/auth');

const router = express.Router();
const prisma = new PrismaClient();

// Get dashboard statistics
router.get('/stats', authenticate, tenantIsolation, async (req, res) => {
  try {
    if (req.user.role === 'SUPER_ADMIN') {
      // Platform-wide stats
      const [schoolCount, userCount, studentCount, classCount] = await Promise.all([
        prisma.school.count(),
        prisma.user.count(),
        prisma.student.count(),
        prisma.class.count(),
      ]);

      const schools = await prisma.school.findMany({
        include: {
          _count: {
            select: { students: true, users: true, classes: true },
          },
        },
        orderBy: { createdAt: 'desc' },
        take: 10,
      });

      return res.json({
        success: true,
        data: {
          totalSchools: schoolCount,
          totalUsers: userCount,
          totalStudents: studentCount,
          totalClasses: classCount,
          recentSchools: schools,
        },
      });
    }

    // School-specific stats
    const schoolId = req.schoolId;
    const [studentCount, teacherCount, classCount, subjectCount] = await Promise.all([
      prisma.student.count({ where: { schoolId, isActive: true } }),
      prisma.user.count({ where: { schoolId, role: 'TEACHER', isActive: true } }),
      prisma.class.count({ where: { schoolId, isActive: true } }),
      prisma.subject.count({ where: { schoolId, isActive: true } }),
    ]);

    // Today's attendance
    const today = new Date();
    today.setHours(0, 0, 0, 0);
    const tomorrow = new Date(today);
    tomorrow.setDate(tomorrow.getDate() + 1);

    const [presentCount, absentCount, lateCount] = await Promise.all([
      prisma.attendance.count({
        where: { schoolId, date: { gte: today, lt: tomorrow }, status: 'PRESENT' },
      }),
      prisma.attendance.count({
        where: { schoolId, date: { gte: today, lt: tomorrow }, status: 'ABSENT' },
      }),
      prisma.attendance.count({
        where: { schoolId, date: { gte: today, lt: tomorrow }, status: 'LATE' },
      }),
    ]);

    // Recent announcements
    const announcements = await prisma.announcement.findMany({
      where: { schoolId, isActive: true },
      orderBy: { createdAt: 'desc' },
      take: 5,
    });

    res.json({
      success: true,
      data: {
        students: studentCount,
        teachers: teacherCount,
        classes: classCount,
        subjects: subjectCount,
        attendance: {
          present: presentCount,
          absent: absentCount,
          late: lateCount,
          total: presentCount + absentCount + lateCount,
        },
        recentAnnouncements: announcements,
      },
    });
  } catch (error) {
    console.error('Dashboard error:', error);
    res.status(500).json({ success: false, message: 'Server error' });
  }
});

module.exports = router;
