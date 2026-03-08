const express = require('express');
const { PrismaClient } = require('@prisma/client');
const { body, validationResult } = require('express-validator');
const { authenticate, authorize, tenantIsolation } = require('../middleware/auth');

const router = express.Router();
const prisma = new PrismaClient();

// Get classes for current school
router.get('/', authenticate, tenantIsolation, async (req, res) => {
  try {
    const where = {};
    if (req.user.role !== 'SUPER_ADMIN') {
      where.schoolId = req.schoolId;
    } else if (req.query.schoolId) {
      where.schoolId = req.query.schoolId;
    }

    const classes = await prisma.class.findMany({
      where,
      include: {
        teacher: { select: { id: true, name: true, email: true } },
        _count: { select: { students: true, subjects: true } },
      },
      orderBy: [{ grade: 'asc' }, { section: 'asc' }],
    });

    res.json({ success: true, data: classes });
  } catch (error) {
    res.status(500).json({ success: false, message: 'Server error' });
  }
});

// Get single class with students
router.get('/:id', authenticate, tenantIsolation, async (req, res) => {
  try {
    const classData = await prisma.class.findFirst({
      where: {
        id: req.params.id,
        ...(req.user.role !== 'SUPER_ADMIN' ? { schoolId: req.schoolId } : {}),
      },
      include: {
        teacher: { select: { id: true, name: true, email: true } },
        students: { orderBy: { name: 'asc' } },
        subjects: { include: { teacher: { select: { id: true, name: true } } } },
      },
    });

    if (!classData) {
      return res.status(404).json({ success: false, message: 'Class not found' });
    }

    res.json({ success: true, data: classData });
  } catch (error) {
    res.status(500).json({ success: false, message: 'Server error' });
  }
});

// Create class
router.post(
  '/',
  authenticate,
  authorize('SUPER_ADMIN', 'SCHOOL_ADMIN'),
  tenantIsolation,
  [
    body('name').notEmpty().withMessage('Class name is required'),
    body('grade').notEmpty().withMessage('Grade is required'),
  ],
  async (req, res) => {
    try {
      const errors = validationResult(req);
      if (!errors.isEmpty()) {
        return res.status(400).json({ success: false, errors: errors.array() });
      }

      const schoolId = req.user.role === 'SUPER_ADMIN' ? (req.body.schoolId || req.schoolId) : req.schoolId;
      const { name, grade, section, teacherId, academicYear, capacity } = req.body;

      const classData = await prisma.class.create({
        data: { schoolId, name, grade, section, teacherId, academicYear, capacity },
        include: {
          teacher: { select: { id: true, name: true } },
        },
      });

      res.status(201).json({ success: true, data: classData });
    } catch (error) {
      res.status(500).json({ success: false, message: 'Server error' });
    }
  }
);

// Update class
router.put('/:id', authenticate, authorize('SUPER_ADMIN', 'SCHOOL_ADMIN'), tenantIsolation, async (req, res) => {
  try {
    const existing = await prisma.class.findFirst({
      where: {
        id: req.params.id,
        ...(req.user.role !== 'SUPER_ADMIN' ? { schoolId: req.schoolId } : {}),
      },
    });

    if (!existing) {
      return res.status(404).json({ success: false, message: 'Class not found' });
    }

    const { name, grade, section, teacherId, academicYear, capacity, isActive } = req.body;

    const updated = await prisma.class.update({
      where: { id: req.params.id },
      data: {
        ...(name && { name }),
        ...(grade && { grade }),
        ...(section !== undefined && { section }),
        ...(teacherId !== undefined && { teacherId }),
        ...(academicYear !== undefined && { academicYear }),
        ...(capacity !== undefined && { capacity }),
        ...(isActive !== undefined && { isActive }),
      },
    });

    res.json({ success: true, data: updated });
  } catch (error) {
    res.status(500).json({ success: false, message: 'Server error' });
  }
});

// Delete class
router.delete('/:id', authenticate, authorize('SUPER_ADMIN', 'SCHOOL_ADMIN'), tenantIsolation, async (req, res) => {
  try {
    const existing = await prisma.class.findFirst({
      where: {
        id: req.params.id,
        ...(req.user.role !== 'SUPER_ADMIN' ? { schoolId: req.schoolId } : {}),
      },
    });

    if (!existing) {
      return res.status(404).json({ success: false, message: 'Class not found' });
    }

    await prisma.class.delete({ where: { id: req.params.id } });
    res.json({ success: true, message: 'Class deleted successfully' });
  } catch (error) {
    res.status(500).json({ success: false, message: 'Server error' });
  }
});

module.exports = router;
