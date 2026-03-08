const express = require('express');
const { PrismaClient } = require('@prisma/client');
const { body, validationResult } = require('express-validator');
const { authenticate, authorize, tenantIsolation } = require('../middleware/auth');

const router = express.Router();
const prisma = new PrismaClient();

// Get students for current school
router.get('/', authenticate, tenantIsolation, async (req, res) => {
  try {
    const where = { schoolId: req.schoolId };

    if (req.query.classId) where.classId = req.query.classId;
    if (req.query.search) {
      where.OR = [
        { name: { contains: req.query.search } },
        { studentNumber: { contains: req.query.search } },
      ];
    }

    // For super admin with schoolId query param
    if (req.user.role === 'SUPER_ADMIN' && req.query.schoolId) {
      where.schoolId = req.query.schoolId;
    }

    const students = await prisma.student.findMany({
      where,
      include: {
        class: { select: { name: true, grade: true, section: true } },
      },
      orderBy: { name: 'asc' },
    });

    res.json({ success: true, data: students });
  } catch (error) {
    res.status(500).json({ success: false, message: 'Server error' });
  }
});

// Get single student
router.get('/:id', authenticate, tenantIsolation, async (req, res) => {
  try {
    const student = await prisma.student.findFirst({
      where: {
        id: req.params.id,
        ...(req.user.role !== 'SUPER_ADMIN' ? { schoolId: req.schoolId } : {}),
      },
      include: {
        class: true,
        grades: { include: { subject: true }, orderBy: { date: 'desc' } },
        attendance: { orderBy: { date: 'desc' }, take: 30 },
      },
    });

    if (!student) {
      return res.status(404).json({ success: false, message: 'Student not found' });
    }

    res.json({ success: true, data: student });
  } catch (error) {
    res.status(500).json({ success: false, message: 'Server error' });
  }
});

// Create student
router.post(
  '/',
  authenticate,
  authorize('SUPER_ADMIN', 'SCHOOL_ADMIN', 'TEACHER'),
  tenantIsolation,
  [
    body('name').notEmpty().withMessage('Student name is required'),
    body('studentNumber').notEmpty().withMessage('Student number is required'),
  ],
  async (req, res) => {
    try {
      const errors = validationResult(req);
      if (!errors.isEmpty()) {
        return res.status(400).json({ success: false, errors: errors.array() });
      }

      const schoolId = req.user.role === 'SUPER_ADMIN' ? (req.body.schoolId || req.schoolId) : req.schoolId;

      const {
        name, nameAr, studentNumber, email, phone, dateOfBirth,
        gender, guardianName, guardianPhone, guardianEmail, address, classId,
      } = req.body;

      // Check unique student number within school
      const existing = await prisma.student.findFirst({
        where: { schoolId, studentNumber },
      });
      if (existing) {
        return res.status(400).json({ success: false, message: 'Student number already exists in this school' });
      }

      const student = await prisma.student.create({
        data: {
          schoolId,
          name,
          nameAr,
          studentNumber,
          email,
          phone,
          dateOfBirth: dateOfBirth ? new Date(dateOfBirth) : null,
          gender,
          guardianName,
          guardianPhone,
          guardianEmail,
          address,
          classId,
        },
        include: { class: true },
      });

      res.status(201).json({ success: true, data: student });
    } catch (error) {
      console.error('Create student error:', error);
      res.status(500).json({ success: false, message: 'Server error' });
    }
  }
);

// Update student
router.put('/:id', authenticate, authorize('SUPER_ADMIN', 'SCHOOL_ADMIN', 'TEACHER'), tenantIsolation, async (req, res) => {
  try {
    const student = await prisma.student.findFirst({
      where: {
        id: req.params.id,
        ...(req.user.role !== 'SUPER_ADMIN' ? { schoolId: req.schoolId } : {}),
      },
    });

    if (!student) {
      return res.status(404).json({ success: false, message: 'Student not found' });
    }

    const {
      name, nameAr, email, phone, dateOfBirth, gender,
      guardianName, guardianPhone, guardianEmail, address, classId, isActive,
    } = req.body;

    const updated = await prisma.student.update({
      where: { id: req.params.id },
      data: {
        ...(name && { name }),
        ...(nameAr !== undefined && { nameAr }),
        ...(email !== undefined && { email }),
        ...(phone !== undefined && { phone }),
        ...(dateOfBirth && { dateOfBirth: new Date(dateOfBirth) }),
        ...(gender !== undefined && { gender }),
        ...(guardianName !== undefined && { guardianName }),
        ...(guardianPhone !== undefined && { guardianPhone }),
        ...(guardianEmail !== undefined && { guardianEmail }),
        ...(address !== undefined && { address }),
        ...(classId !== undefined && { classId }),
        ...(isActive !== undefined && { isActive }),
      },
      include: { class: true },
    });

    res.json({ success: true, data: updated });
  } catch (error) {
    res.status(500).json({ success: false, message: 'Server error' });
  }
});

// Delete student
router.delete('/:id', authenticate, authorize('SUPER_ADMIN', 'SCHOOL_ADMIN'), tenantIsolation, async (req, res) => {
  try {
    const student = await prisma.student.findFirst({
      where: {
        id: req.params.id,
        ...(req.user.role !== 'SUPER_ADMIN' ? { schoolId: req.schoolId } : {}),
      },
    });

    if (!student) {
      return res.status(404).json({ success: false, message: 'Student not found' });
    }

    await prisma.student.delete({ where: { id: req.params.id } });
    res.json({ success: true, message: 'Student deleted successfully' });
  } catch (error) {
    res.status(500).json({ success: false, message: 'Server error' });
  }
});

module.exports = router;
