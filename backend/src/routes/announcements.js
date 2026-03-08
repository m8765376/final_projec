const express = require('express');
const { PrismaClient } = require('@prisma/client');
const { body, validationResult } = require('express-validator');
const { authenticate, authorize, tenantIsolation } = require('../middleware/auth');

const router = express.Router();
const prisma = new PrismaClient();

// Get announcements
router.get('/', authenticate, tenantIsolation, async (req, res) => {
  try {
    const where = {};
    if (req.user.role !== 'SUPER_ADMIN') {
      where.schoolId = req.schoolId;
    } else if (req.query.schoolId) {
      where.schoolId = req.query.schoolId;
    }

    const announcements = await prisma.announcement.findMany({
      where,
      orderBy: { createdAt: 'desc' },
      take: parseInt(req.query.limit) || 50,
    });

    res.json({ success: true, data: announcements });
  } catch (error) {
    res.status(500).json({ success: false, message: 'Server error' });
  }
});

// Create announcement
router.post(
  '/',
  authenticate,
  authorize('SUPER_ADMIN', 'SCHOOL_ADMIN'),
  tenantIsolation,
  [
    body('title').notEmpty().withMessage('Title is required'),
    body('content').notEmpty().withMessage('Content is required'),
  ],
  async (req, res) => {
    try {
      const errors = validationResult(req);
      if (!errors.isEmpty()) {
        return res.status(400).json({ success: false, errors: errors.array() });
      }

      const schoolId = req.user.role === 'SUPER_ADMIN' ? (req.body.schoolId || req.schoolId) : req.schoolId;
      const { title, content, priority } = req.body;

      const announcement = await prisma.announcement.create({
        data: { schoolId, title, content, priority },
      });

      res.status(201).json({ success: true, data: announcement });
    } catch (error) {
      res.status(500).json({ success: false, message: 'Server error' });
    }
  }
);

// Update announcement
router.put('/:id', authenticate, authorize('SUPER_ADMIN', 'SCHOOL_ADMIN'), tenantIsolation, async (req, res) => {
  try {
    const existing = await prisma.announcement.findFirst({
      where: {
        id: req.params.id,
        ...(req.user.role !== 'SUPER_ADMIN' ? { schoolId: req.schoolId } : {}),
      },
    });

    if (!existing) {
      return res.status(404).json({ success: false, message: 'Announcement not found' });
    }

    const { title, content, priority, isActive } = req.body;

    const updated = await prisma.announcement.update({
      where: { id: req.params.id },
      data: {
        ...(title && { title }),
        ...(content && { content }),
        ...(priority && { priority }),
        ...(isActive !== undefined && { isActive }),
      },
    });

    res.json({ success: true, data: updated });
  } catch (error) {
    res.status(500).json({ success: false, message: 'Server error' });
  }
});

// Delete announcement
router.delete('/:id', authenticate, authorize('SUPER_ADMIN', 'SCHOOL_ADMIN'), tenantIsolation, async (req, res) => {
  try {
    const existing = await prisma.announcement.findFirst({
      where: {
        id: req.params.id,
        ...(req.user.role !== 'SUPER_ADMIN' ? { schoolId: req.schoolId } : {}),
      },
    });

    if (!existing) {
      return res.status(404).json({ success: false, message: 'Announcement not found' });
    }

    await prisma.announcement.delete({ where: { id: req.params.id } });
    res.json({ success: true, message: 'Announcement deleted successfully' });
  } catch (error) {
    res.status(500).json({ success: false, message: 'Server error' });
  }
});

module.exports = router;
