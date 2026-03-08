const express = require('express');
const { PrismaClient } = require('@prisma/client');
const { body, validationResult } = require('express-validator');
const { authenticate, authorize, tenantIsolation } = require('../middleware/auth');

const router = express.Router();
const prisma = new PrismaClient();

// Get subjects
router.get('/', authenticate, tenantIsolation, async (req, res) => {
  try {
    const where = {};
    if (req.user.role !== 'SUPER_ADMIN') {
      where.schoolId = req.schoolId;
    } else if (req.query.schoolId) {
      where.schoolId = req.query.schoolId;
    }
    if (req.query.classId) where.classId = req.query.classId;

    const subjects = await prisma.subject.findMany({
      where,
      include: {
        teacher: { select: { id: true, name: true } },
        class: { select: { id: true, name: true, grade: true } },
      },
      orderBy: { name: 'asc' },
    });

    res.json({ success: true, data: subjects });
  } catch (error) {
    res.status(500).json({ success: false, message: 'Server error' });
  }
});

// Create subject
router.post(
  '/',
  authenticate,
  authorize('SUPER_ADMIN', 'SCHOOL_ADMIN'),
  tenantIsolation,
  [body('name').notEmpty().withMessage('Subject name is required')],
  async (req, res) => {
    try {
      const errors = validationResult(req);
      if (!errors.isEmpty()) {
        return res.status(400).json({ success: false, errors: errors.array() });
      }

      const schoolId = req.user.role === 'SUPER_ADMIN' ? (req.body.schoolId || req.schoolId) : req.schoolId;
      const { name, nameAr, code, classId, teacherId } = req.body;

      const subject = await prisma.subject.create({
        data: { schoolId, name, nameAr, code, classId, teacherId },
        include: {
          teacher: { select: { id: true, name: true } },
          class: { select: { id: true, name: true } },
        },
      });

      res.status(201).json({ success: true, data: subject });
    } catch (error) {
      res.status(500).json({ success: false, message: 'Server error' });
    }
  }
);

// Update subject
router.put('/:id', authenticate, authorize('SUPER_ADMIN', 'SCHOOL_ADMIN'), tenantIsolation, async (req, res) => {
  try {
    const existing = await prisma.subject.findFirst({
      where: {
        id: req.params.id,
        ...(req.user.role !== 'SUPER_ADMIN' ? { schoolId: req.schoolId } : {}),
      },
    });

    if (!existing) {
      return res.status(404).json({ success: false, message: 'Subject not found' });
    }

    const { name, nameAr, code, classId, teacherId, isActive } = req.body;

    const updated = await prisma.subject.update({
      where: { id: req.params.id },
      data: {
        ...(name && { name }),
        ...(nameAr !== undefined && { nameAr }),
        ...(code !== undefined && { code }),
        ...(classId !== undefined && { classId }),
        ...(teacherId !== undefined && { teacherId }),
        ...(isActive !== undefined && { isActive }),
      },
    });

    res.json({ success: true, data: updated });
  } catch (error) {
    res.status(500).json({ success: false, message: 'Server error' });
  }
});

// Delete subject
router.delete('/:id', authenticate, authorize('SUPER_ADMIN', 'SCHOOL_ADMIN'), tenantIsolation, async (req, res) => {
  try {
    const existing = await prisma.subject.findFirst({
      where: {
        id: req.params.id,
        ...(req.user.role !== 'SUPER_ADMIN' ? { schoolId: req.schoolId } : {}),
      },
    });

    if (!existing) {
      return res.status(404).json({ success: false, message: 'Subject not found' });
    }

    await prisma.subject.delete({ where: { id: req.params.id } });
    res.json({ success: true, message: 'Subject deleted successfully' });
  } catch (error) {
    res.status(500).json({ success: false, message: 'Server error' });
  }
});

module.exports = router;
