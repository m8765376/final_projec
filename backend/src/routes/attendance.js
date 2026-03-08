const express = require('express');
const { PrismaClient } = require('@prisma/client');
const { body, validationResult } = require('express-validator');
const { authenticate, authorize, tenantIsolation } = require('../middleware/auth');

const router = express.Router();
const prisma = new PrismaClient();

// Get attendance records
router.get('/', authenticate, tenantIsolation, async (req, res) => {
  try {
    const where = {};
    if (req.user.role !== 'SUPER_ADMIN') {
      where.schoolId = req.schoolId;
    } else if (req.query.schoolId) {
      where.schoolId = req.query.schoolId;
    }

    if (req.query.studentId) where.studentId = req.query.studentId;
    if (req.query.date) where.date = new Date(req.query.date);
    if (req.query.status) where.status = req.query.status;

    const attendance = await prisma.attendance.findMany({
      where,
      include: {
        student: { select: { id: true, name: true, studentNumber: true, classId: true } },
      },
      orderBy: { date: 'desc' },
      take: parseInt(req.query.limit) || 100,
    });

    res.json({ success: true, data: attendance });
  } catch (error) {
    res.status(500).json({ success: false, message: 'Server error' });
  }
});

// Record attendance (single)
router.post(
  '/',
  authenticate,
  authorize('SUPER_ADMIN', 'SCHOOL_ADMIN', 'TEACHER'),
  tenantIsolation,
  [
    body('studentId').notEmpty(),
    body('date').notEmpty(),
    body('status').isIn(['PRESENT', 'ABSENT', 'LATE', 'EXCUSED']),
  ],
  async (req, res) => {
    try {
      const errors = validationResult(req);
      if (!errors.isEmpty()) {
        return res.status(400).json({ success: false, errors: errors.array() });
      }

      const schoolId = req.user.role === 'SUPER_ADMIN' ? (req.body.schoolId || req.schoolId) : req.schoolId;
      const { studentId, date, status, notes } = req.body;

      const attendance = await prisma.attendance.upsert({
        where: {
          studentId_date: { studentId, date: new Date(date) },
        },
        update: { status, notes },
        create: {
          schoolId,
          studentId,
          date: new Date(date),
          status,
          notes,
        },
        include: {
          student: { select: { id: true, name: true } },
        },
      });

      res.status(201).json({ success: true, data: attendance });
    } catch (error) {
      res.status(500).json({ success: false, message: 'Server error' });
    }
  }
);

// Bulk attendance (for a class)
router.post(
  '/bulk',
  authenticate,
  authorize('SUPER_ADMIN', 'SCHOOL_ADMIN', 'TEACHER'),
  tenantIsolation,
  async (req, res) => {
    try {
      const { records, date } = req.body;
      if (!Array.isArray(records) || records.length === 0) {
        return res.status(400).json({ success: false, message: 'Records array is required' });
      }

      const schoolId = req.user.role === 'SUPER_ADMIN' ? (req.body.schoolId || req.schoolId) : req.schoolId;
      const attendanceDate = new Date(date || new Date().toISOString().split('T')[0]);

      const results = await prisma.$transaction(
        records.map((r) =>
          prisma.attendance.upsert({
            where: {
              studentId_date: { studentId: r.studentId, date: attendanceDate },
            },
            update: { status: r.status, notes: r.notes },
            create: {
              schoolId,
              studentId: r.studentId,
              date: attendanceDate,
              status: r.status,
              notes: r.notes,
            },
          })
        )
      );

      res.status(201).json({ success: true, data: results, count: results.length });
    } catch (error) {
      res.status(500).json({ success: false, message: 'Server error' });
    }
  }
);

module.exports = router;
