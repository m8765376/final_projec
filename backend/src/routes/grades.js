const express = require('express');
const { PrismaClient } = require('@prisma/client');
const { body, validationResult } = require('express-validator');
const { authenticate, authorize, tenantIsolation } = require('../middleware/auth');

const router = express.Router();
const prisma = new PrismaClient();

// Get grades (filterable by student, subject, class)
router.get('/', authenticate, tenantIsolation, async (req, res) => {
  try {
    const where = {};
    if (req.user.role !== 'SUPER_ADMIN') {
      where.schoolId = req.schoolId;
    } else if (req.query.schoolId) {
      where.schoolId = req.query.schoolId;
    }

    if (req.query.studentId) where.studentId = req.query.studentId;
    if (req.query.subjectId) where.subjectId = req.query.subjectId;
    if (req.query.examType) where.examType = req.query.examType;

    const grades = await prisma.grade.findMany({
      where,
      include: {
        student: { select: { id: true, name: true, studentNumber: true } },
        subject: { select: { id: true, name: true } },
      },
      orderBy: { date: 'desc' },
    });

    res.json({ success: true, data: grades });
  } catch (error) {
    res.status(500).json({ success: false, message: 'Server error' });
  }
});

// Create grade
router.post(
  '/',
  authenticate,
  authorize('SUPER_ADMIN', 'SCHOOL_ADMIN', 'TEACHER'),
  tenantIsolation,
  [
    body('studentId').notEmpty().withMessage('Student ID is required'),
    body('subjectId').notEmpty().withMessage('Subject ID is required'),
    body('score').isNumeric().withMessage('Score must be a number'),
    body('examType').notEmpty().withMessage('Exam type is required'),
  ],
  async (req, res) => {
    try {
      const errors = validationResult(req);
      if (!errors.isEmpty()) {
        return res.status(400).json({ success: false, errors: errors.array() });
      }

      const schoolId = req.user.role === 'SUPER_ADMIN' ? (req.body.schoolId || req.schoolId) : req.schoolId;
      const { studentId, subjectId, score, maxScore, examType, semester, notes, date } = req.body;

      const grade = await prisma.grade.create({
        data: {
          schoolId,
          studentId,
          subjectId,
          score: parseFloat(score),
          maxScore: maxScore ? parseFloat(maxScore) : 100,
          examType,
          semester,
          notes,
          date: date ? new Date(date) : new Date(),
        },
        include: {
          student: { select: { id: true, name: true } },
          subject: { select: { id: true, name: true } },
        },
      });

      res.status(201).json({ success: true, data: grade });
    } catch (error) {
      res.status(500).json({ success: false, message: 'Server error' });
    }
  }
);

// Bulk create grades (for a class)
router.post(
  '/bulk',
  authenticate,
  authorize('SUPER_ADMIN', 'SCHOOL_ADMIN', 'TEACHER'),
  tenantIsolation,
  async (req, res) => {
    try {
      const { grades } = req.body;
      if (!Array.isArray(grades) || grades.length === 0) {
        return res.status(400).json({ success: false, message: 'Grades array is required' });
      }

      const schoolId = req.user.role === 'SUPER_ADMIN' ? (req.body.schoolId || req.schoolId) : req.schoolId;

      const created = await prisma.$transaction(
        grades.map((g) =>
          prisma.grade.create({
            data: {
              schoolId,
              studentId: g.studentId,
              subjectId: g.subjectId,
              score: parseFloat(g.score),
              maxScore: g.maxScore ? parseFloat(g.maxScore) : 100,
              examType: g.examType,
              semester: g.semester,
              notes: g.notes,
              date: g.date ? new Date(g.date) : new Date(),
            },
          })
        )
      );

      res.status(201).json({ success: true, data: created, count: created.length });
    } catch (error) {
      res.status(500).json({ success: false, message: 'Server error' });
    }
  }
);

// Update grade
router.put('/:id', authenticate, authorize('SUPER_ADMIN', 'SCHOOL_ADMIN', 'TEACHER'), tenantIsolation, async (req, res) => {
  try {
    const existing = await prisma.grade.findFirst({
      where: {
        id: req.params.id,
        ...(req.user.role !== 'SUPER_ADMIN' ? { schoolId: req.schoolId } : {}),
      },
    });

    if (!existing) {
      return res.status(404).json({ success: false, message: 'Grade not found' });
    }

    const { score, maxScore, examType, semester, notes } = req.body;

    const updated = await prisma.grade.update({
      where: { id: req.params.id },
      data: {
        ...(score !== undefined && { score: parseFloat(score) }),
        ...(maxScore !== undefined && { maxScore: parseFloat(maxScore) }),
        ...(examType && { examType }),
        ...(semester !== undefined && { semester }),
        ...(notes !== undefined && { notes }),
      },
    });

    res.json({ success: true, data: updated });
  } catch (error) {
    res.status(500).json({ success: false, message: 'Server error' });
  }
});

// Delete grade
router.delete('/:id', authenticate, authorize('SUPER_ADMIN', 'SCHOOL_ADMIN', 'TEACHER'), tenantIsolation, async (req, res) => {
  try {
    const existing = await prisma.grade.findFirst({
      where: {
        id: req.params.id,
        ...(req.user.role !== 'SUPER_ADMIN' ? { schoolId: req.schoolId } : {}),
      },
    });

    if (!existing) {
      return res.status(404).json({ success: false, message: 'Grade not found' });
    }

    await prisma.grade.delete({ where: { id: req.params.id } });
    res.json({ success: true, message: 'Grade deleted successfully' });
  } catch (error) {
    res.status(500).json({ success: false, message: 'Server error' });
  }
});

module.exports = router;
