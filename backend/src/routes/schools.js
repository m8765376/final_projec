const express = require('express');
const { PrismaClient } = require('@prisma/client');
const { body, validationResult } = require('express-validator');
const { authenticate, authorize } = require('../middleware/auth');

const router = express.Router();
const prisma = new PrismaClient();

// Get all schools (super admin only)
router.get('/', authenticate, authorize('SUPER_ADMIN'), async (req, res) => {
  try {
    const schools = await prisma.school.findMany({
      include: {
        _count: {
          select: {
            users: true,
            students: true,
            classes: true,
          },
        },
      },
      orderBy: { createdAt: 'desc' },
    });
    res.json({ success: true, data: schools });
  } catch (error) {
    res.status(500).json({ success: false, message: 'Server error' });
  }
});

// Get single school
router.get('/:id', authenticate, async (req, res) => {
  try {
    const school = await prisma.school.findUnique({
      where: { id: req.params.id },
      include: {
        _count: {
          select: {
            users: true,
            students: true,
            classes: true,
            subjects: true,
          },
        },
      },
    });

    if (!school) {
      return res.status(404).json({ success: false, message: 'School not found' });
    }

    // Non-super-admins can only view their own school
    if (req.user.role !== 'SUPER_ADMIN' && req.user.schoolId !== school.id) {
      return res.status(403).json({ success: false, message: 'Access denied' });
    }

    res.json({ success: true, data: school });
  } catch (error) {
    res.status(500).json({ success: false, message: 'Server error' });
  }
});

// Create school (super admin only)
router.post(
  '/',
  authenticate,
  authorize('SUPER_ADMIN'),
  [
    body('name').notEmpty().withMessage('School name is required'),
    body('code').notEmpty().withMessage('School code is required'),
  ],
  async (req, res) => {
    try {
      const errors = validationResult(req);
      if (!errors.isEmpty()) {
        return res.status(400).json({ success: false, errors: errors.array() });
      }

      const { name, nameAr, code, address, phone, email, website, primaryColor, secondaryColor, settings } = req.body;

      const existingSchool = await prisma.school.findUnique({ where: { code } });
      if (existingSchool) {
        return res.status(400).json({ success: false, message: 'School code already exists' });
      }

      const school = await prisma.school.create({
        data: {
          name,
          nameAr,
          code: code.toUpperCase(),
          address,
          phone,
          email,
          website,
          primaryColor,
          secondaryColor,
          settings: settings ? JSON.stringify(settings) : '{}',
        },
      });

      res.status(201).json({ success: true, data: school });
    } catch (error) {
      console.error('Create school error:', error);
      res.status(500).json({ success: false, message: 'Server error' });
    }
  }
);

// Update school
router.put(
  '/:id',
  authenticate,
  authorize('SUPER_ADMIN', 'SCHOOL_ADMIN'),
  async (req, res) => {
    try {
      // School admins can only update their own school
      if (req.user.role === 'SCHOOL_ADMIN' && req.user.schoolId !== req.params.id) {
        return res.status(403).json({ success: false, message: 'Access denied' });
      }

      const { name, nameAr, address, phone, email, website, primaryColor, secondaryColor, settings, isActive } = req.body;

      const school = await prisma.school.update({
        where: { id: req.params.id },
        data: {
          ...(name && { name }),
          ...(nameAr !== undefined && { nameAr }),
          ...(address !== undefined && { address }),
          ...(phone !== undefined && { phone }),
          ...(email !== undefined && { email }),
          ...(website !== undefined && { website }),
          ...(primaryColor && { primaryColor }),
          ...(secondaryColor && { secondaryColor }),
          ...(settings && { settings: JSON.stringify(settings) }),
          ...(isActive !== undefined && { isActive }),
        },
      });

      res.json({ success: true, data: school });
    } catch (error) {
      res.status(500).json({ success: false, message: 'Server error' });
    }
  }
);

// Delete school (super admin only)
router.delete('/:id', authenticate, authorize('SUPER_ADMIN'), async (req, res) => {
  try {
    await prisma.school.delete({ where: { id: req.params.id } });
    res.json({ success: true, message: 'School deleted successfully' });
  } catch (error) {
    res.status(500).json({ success: false, message: 'Server error' });
  }
});

module.exports = router;
