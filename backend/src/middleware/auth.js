const jwt = require('jsonwebtoken');
const { PrismaClient } = require('@prisma/client');

const prisma = new PrismaClient();

// Verify JWT token
const authenticate = async (req, res, next) => {
  try {
    const authHeader = req.headers.authorization;
    if (!authHeader || !authHeader.startsWith('Bearer ')) {
      return res.status(401).json({ success: false, message: 'Access token required' });
    }

    const token = authHeader.split(' ')[1];
    const decoded = jwt.verify(token, process.env.JWT_SECRET);

    const user = await prisma.user.findUnique({
      where: { id: decoded.userId },
      include: { school: true },
    });

    if (!user || !user.isActive) {
      return res.status(401).json({ success: false, message: 'Invalid or inactive user' });
    }

    req.user = user;
    req.schoolId = user.schoolId;
    next();
  } catch (error) {
    return res.status(401).json({ success: false, message: 'Invalid token' });
  }
};

// Check if user has required role
const authorize = (...roles) => {
  return (req, res, next) => {
    if (!roles.includes(req.user.role)) {
      return res.status(403).json({
        success: false,
        message: 'You do not have permission to perform this action',
      });
    }
    next();
  };
};

// Ensure user can only access their school's data (tenant isolation)
const tenantIsolation = (req, res, next) => {
  if (req.user.role === 'SUPER_ADMIN') {
    // Super admins can access all schools
    return next();
  }

  // For school-bound users, enforce school isolation
  if (!req.user.schoolId) {
    return res.status(403).json({
      success: false,
      message: 'User is not assigned to any school',
    });
  }

  // Override any schoolId in params/query/body with the user's school
  req.schoolId = req.user.schoolId;
  next();
};

module.exports = { authenticate, authorize, tenantIsolation };
