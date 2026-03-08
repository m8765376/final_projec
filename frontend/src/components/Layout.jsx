import React, { useState } from 'react';
import { Link, useLocation, useNavigate } from 'react-router-dom';
import { useAuth } from '../context/AuthContext';
import {
  LayoutDashboard,
  School,
  Users,
  GraduationCap,
  BookOpen,
  ClipboardList,
  CalendarCheck,
  Megaphone,
  Settings,
  LogOut,
  Menu,
  X,
  ChevronLeft,
} from 'lucide-react';

const navItems = [
  { path: '/', label: 'لوحة التحكم', labelEn: 'Dashboard', icon: LayoutDashboard, roles: ['SUPER_ADMIN', 'SCHOOL_ADMIN', 'TEACHER'] },
  { path: '/schools', label: 'المدارس', labelEn: 'Schools', icon: School, roles: ['SUPER_ADMIN'] },
  { path: '/students', label: 'الطلاب', labelEn: 'Students', icon: GraduationCap, roles: ['SUPER_ADMIN', 'SCHOOL_ADMIN', 'TEACHER'] },
  { path: '/classes', label: 'الفصول', labelEn: 'Classes', icon: BookOpen, roles: ['SUPER_ADMIN', 'SCHOOL_ADMIN', 'TEACHER'] },
  { path: '/subjects', label: 'المواد', labelEn: 'Subjects', icon: ClipboardList, roles: ['SUPER_ADMIN', 'SCHOOL_ADMIN', 'TEACHER'] },
  { path: '/grades', label: 'الدرجات', labelEn: 'Grades', icon: ClipboardList, roles: ['SUPER_ADMIN', 'SCHOOL_ADMIN', 'TEACHER'] },
  { path: '/attendance', label: 'الحضور', labelEn: 'Attendance', icon: CalendarCheck, roles: ['SUPER_ADMIN', 'SCHOOL_ADMIN', 'TEACHER'] },
  { path: '/users', label: 'المستخدمين', labelEn: 'Users', icon: Users, roles: ['SUPER_ADMIN', 'SCHOOL_ADMIN'] },
  { path: '/announcements', label: 'الإعلانات', labelEn: 'Announcements', icon: Megaphone, roles: ['SUPER_ADMIN', 'SCHOOL_ADMIN', 'TEACHER'] },
  { path: '/settings', label: 'الإعدادات', labelEn: 'Settings', icon: Settings, roles: ['SUPER_ADMIN', 'SCHOOL_ADMIN'] },
];

export default function Layout({ children }) {
  const { user, logout } = useAuth();
  const location = useLocation();
  const navigate = useNavigate();
  const [sidebarOpen, setSidebarOpen] = useState(false);

  const filteredNavItems = navItems.filter((item) => item.roles.includes(user?.role));

  const handleLogout = () => {
    logout();
    navigate('/login');
  };

  const schoolName = user?.school?.name || 'منصة إدارة المدارس';
  const primaryColor = user?.school?.primaryColor || '#1a56db';

  return (
    <div className="min-h-screen bg-gray-50 flex">
      {/* Mobile sidebar overlay */}
      {sidebarOpen && (
        <div
          className="fixed inset-0 bg-black bg-opacity-50 z-40 lg:hidden"
          onClick={() => setSidebarOpen(false)}
        />
      )}

      {/* Sidebar */}
      <aside
        className={`fixed lg:static inset-y-0 right-0 z-50 w-72 bg-white shadow-xl transform transition-transform duration-300 ease-in-out ${
          sidebarOpen ? 'translate-x-0' : 'translate-x-full lg:translate-x-0'
        }`}
      >
        <div className="flex flex-col h-full">
          {/* Logo / School Name */}
          <div
            className="p-6 text-white"
            style={{ backgroundColor: primaryColor }}
          >
            <div className="flex items-center justify-between">
              <div>
                <h1 className="text-lg font-bold truncate">{schoolName}</h1>
                <p className="text-sm opacity-80 mt-1">
                  {user?.role === 'SUPER_ADMIN' ? 'مدير النظام' :
                   user?.role === 'SCHOOL_ADMIN' ? 'مدير المدرسة' :
                   user?.role === 'TEACHER' ? 'معلم' : 'مستخدم'}
                </p>
              </div>
              <button
                onClick={() => setSidebarOpen(false)}
                className="lg:hidden text-white hover:bg-white/20 rounded-lg p-1"
              >
                <X size={20} />
              </button>
            </div>
          </div>

          {/* Navigation */}
          <nav className="flex-1 p-4 space-y-1 overflow-y-auto">
            {filteredNavItems.map((item) => {
              const isActive = location.pathname === item.path;
              const Icon = item.icon;
              return (
                <Link
                  key={item.path}
                  to={item.path}
                  onClick={() => setSidebarOpen(false)}
                  className={`flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium transition-all duration-200 ${
                    isActive
                      ? 'text-white shadow-md'
                      : 'text-gray-600 hover:bg-gray-100'
                  }`}
                  style={isActive ? { backgroundColor: primaryColor } : {}}
                >
                  <Icon size={20} />
                  <span>{item.label}</span>
                </Link>
              );
            })}
          </nav>

          {/* User Info & Logout */}
          <div className="p-4 border-t border-gray-200">
            <div className="flex items-center gap-3 mb-3 px-2">
              <div className="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 font-bold">
                {user?.name?.charAt(0)}
              </div>
              <div className="flex-1 min-w-0">
                <p className="text-sm font-medium text-gray-900 truncate">{user?.name}</p>
                <p className="text-xs text-gray-500 truncate">{user?.email}</p>
              </div>
            </div>
            <button
              onClick={handleLogout}
              className="flex items-center gap-2 w-full px-4 py-2.5 text-red-600 hover:bg-red-50 rounded-lg transition-colors text-sm font-medium"
            >
              <LogOut size={18} />
              <span>تسجيل الخروج</span>
            </button>
          </div>
        </div>
      </aside>

      {/* Main Content */}
      <div className="flex-1 flex flex-col min-h-screen">
        {/* Top Bar */}
        <header className="bg-white shadow-sm border-b border-gray-200 px-6 py-4 flex items-center justify-between">
          <button
            onClick={() => setSidebarOpen(true)}
            className="lg:hidden text-gray-600 hover:bg-gray-100 rounded-lg p-2"
          >
            <Menu size={24} />
          </button>
          <div className="flex items-center gap-4">
            <h2 className="text-lg font-bold text-gray-800">
              {filteredNavItems.find((i) => i.path === location.pathname)?.label || 'لوحة التحكم'}
            </h2>
          </div>
          <div className="text-sm text-gray-500">
            {new Date().toLocaleDateString('ar-SA', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' })}
          </div>
        </header>

        {/* Page Content */}
        <main className="flex-1 p-6">{children}</main>
      </div>
    </div>
  );
}
