const express = require('express');
const bcrypt = require('bcryptjs');
const { PrismaClient } = require('@prisma/client');
const { body, validationResult } = require('express-validator');
const { authenticate, authorize, tenantIsolation } = require('../middleware/auth');

const router = express.Router();
const prisma = new PrismaClient();

// Get users (filtered by school for non-super-admins)
router.get('/', authenticate, tenantIsolation, async (req, res) => {
  try {
    const where = {};
    if (req.user.role !== 'SUPER_ADMIN') {
      where.schoolId = req.schoolId;
    } else if (req.query.schoolId) {
      where.schoolId = req.query.schoolId;
    }

    if (req.query.role) {
      where.role = req.query.role;
    }

    const users = await prisma.user.findMany({
      where,
      select: {
        id: true,
        name: true,
        email: true,
        role: true,
        phone: true,
        isActive: true,
        schoolId: true,
        createdAt: true,
        school: { select: { name: true, code: true } },
      },
      orderBy: { createdAt: 'desc' },
    });

    res.json({ success: true, data: users });
  } catch (error) {
    res.status(500).json({ success: false, message: 'Server error' });
  }
});

// Create user
router.post(
  '/',
  authenticate,
  authorize('SUPER_ADMIN', 'SCHOOL_ADMIN'),
  tenantIsolation,
  [
    body('name').notEmpty().withMessage('Name is required'),
    body('email').isEmail().withMessage('Valid email is required'),
    body('password').isLength({ min: 6 }).withMessage('Password must be at least 6 characters'),
    body('role').isIn(['SCHOOL_ADMIN', 'TEACHER', 'STUDENT']).withMessage('Invalid role'),
  ],
  async (req, res) => {
    try {
      const errors = validationResult(req);
      if (!errors.isEmpty()) {
        return res.status(400).json({ success: false, errors: errors.array() });
      }

      const { name, email, password, role, phone, schoolId } = req.body;

      // School admins can only create users in their school
      const targetSchoolId = req.user.role === 'SUPER_ADMIN' ? (schoolId || req.user.schoolId) : req.schoolId;

      // School admins cannot create other school admins
      if (req.user.role === 'SCHOOL_ADMIN' && role === 'SCHOOL_ADMIN') {
        return res.status(403).json({ success: false, message: 'Cannot create school admin users' });
      }

      const existingUser = await prisma.user.findUnique({ where: { email } });
      if (existingUser) {
        return res.status(400).json({ success: false, message: 'Email already exists' });
      }

      const hashedPassword = await bcrypt.hash(password, 10);

      const user = await prisma.user.create({
        data: {
          name,
          email,
          password: hashedPassword,
          role,
          phone,
          schoolId: targetSchoolId,
        },
        select: {
          id: true,
          name: true,
          email: true,
          role: true,
          phone: true,
          schoolId: true,
          createdAt: true,
        },
      });

      res.status(201).json({ success: true, data: user });
    } catch (error) {
      console.error('Create user error:', error);
      res.status(500).json({ success: false, message: 'Server error' });
    }
  }
);

// Update user
router.put('/:id', authenticate, authorize('SUPER_ADMIN', 'SCHOOL_ADMIN'), tenantIsolation, async (req, res) => {
  try {
    const targetUser = await prisma.user.findUnique({ where: { id: req.params.id } });
    if (!targetUser) {
      return res.status(404).json({ success: false, message: 'User not found' });
    }

    // School admins can only update users in their school
    if (req.user.role === 'SCHOOL_ADMIN' && targetUser.schoolId !== req.schoolId) {
      return res.status(403).json({ success: false, message: 'Access denied' });
    }

    const { name, email, phone, role, isActive, password } = req.body;
    const updateData = {};

    if (name) updateData.name = name;
    if (email) updateData.email = email;
    if (phone !== undefined) updateData.phone = phone;
    if (role) updateData.role = role;
    if (isActive !== undefined) updateData.isActive = isActive;
    if (password) updateData.password = await bcrypt.hash(password, 10);

    const user = await prisma.user.update({
      where: { id: req.params.id },
      data: updateData,
      select: {
        id: true,
        name: true,
        email: true,
        role: true,
        phone: true,
        isActive: true,
        schoolId: true,
      },
    });

    res.json({ success: true, data: user });
  } catch (error) {
    res.status(500).json({ success: false, message: 'Server error' });
  }
});

// Delete user
router.delete('/:id', authenticate, authorize('SUPER_ADMIN', 'SCHOOL_ADMIN'), tenantIsolation, async (req, res) => {
  try {
    const targetUser = await prisma.user.findUnique({ where: { id: req.params.id } });
    if (!targetUser) {
      return res.status(404).json({ success: false, message: 'User not found' });
    }

    if (req.user.role === 'SCHOOL_ADMIN' && targetUser.schoolId !== req.schoolId) {
      return res.status(403).json({ success: false, message: 'Access denied' });
    }

    await prisma.user.delete({ where: { id: req.params.id } });
    res.json({ success: true, message: 'User deleted successfully' });
  } catch (error) {
    res.status(500).json({ success: false, message: 'Server error' });
  }
});

module.exports = router;
