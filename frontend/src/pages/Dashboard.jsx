import React, { useState, useEffect } from 'react';
import { useAuth } from '../context/AuthContext';
import { dashboardAPI } from '../api/client';
import {
  GraduationCap, Users, BookOpen, ClipboardList,
  School, TrendingUp, Calendar, Megaphone,
} from 'lucide-react';

export default function Dashboard() {
  const { user, isSuperAdmin } = useAuth();
  const [stats, setStats] = useState(null);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    loadStats();
  }, []);

  const loadStats = async () => {
    try {
      const res = await dashboardAPI.stats();
      setStats(res.data.data);
    } catch (error) {
      console.error('Failed to load stats:', error);
    } finally {
      setLoading(false);
    }
  };

  if (loading) {
    return (
      <div className="flex items-center justify-center h-64">
        <div className="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600" />
      </div>
    );
  }

  if (isSuperAdmin) {
    return <SuperAdminDashboard stats={stats} />;
  }

  return <SchoolDashboard stats={stats} user={user} />;
}

function SuperAdminDashboard({ stats }) {
  if (!stats) return null;

  return (
    <div className="space-y-6">
      <h2 className="text-2xl font-bold text-gray-800">نظرة عامة على المنصة</h2>

      {/* Stats Grid */}
      <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <StatCard
          icon={School}
          label="المدارس"
          value={stats.totalSchools}
          color="bg-blue-500"
        />
        <StatCard
          icon={Users}
          label="المستخدمين"
          value={stats.totalUsers}
          color="bg-green-500"
        />
        <StatCard
          icon={GraduationCap}
          label="الطلاب"
          value={stats.totalStudents}
          color="bg-purple-500"
        />
        <StatCard
          icon={BookOpen}
          label="الفصول"
          value={stats.totalClasses}
          color="bg-orange-500"
        />
      </div>

      {/* Schools List */}
      <div className="card">
        <h3 className="text-lg font-bold text-gray-800 mb-4">المدارس المسجلة</h3>
        <div className="overflow-x-auto">
          <table className="w-full text-sm">
            <thead>
              <tr className="text-right border-b border-gray-200">
                <th className="pb-3 font-medium text-gray-500">المدرسة</th>
                <th className="pb-3 font-medium text-gray-500">الرمز</th>
                <th className="pb-3 font-medium text-gray-500">الطلاب</th>
                <th className="pb-3 font-medium text-gray-500">المستخدمين</th>
                <th className="pb-3 font-medium text-gray-500">الفصول</th>
              </tr>
            </thead>
            <tbody>
              {stats.recentSchools?.map((school) => (
                <tr key={school.id} className="border-b border-gray-50">
                  <td className="py-3">
                    <div className="flex items-center gap-3">
                      <div
                        className="w-10 h-10 rounded-lg flex items-center justify-center text-white font-bold text-sm"
                        style={{ backgroundColor: school.primaryColor || '#3b82f6' }}
                      >
                        {school.name.charAt(0)}
                      </div>
                      <div>
                        <p className="font-medium text-gray-800">{school.name}</p>
                        {school.nameAr && (
                          <p className="text-xs text-gray-500">{school.nameAr}</p>
                        )}
                      </div>
                    </div>
                  </td>
                  <td className="py-3 font-mono text-gray-600">{school.code}</td>
                  <td className="py-3 text-gray-600">{school._count.students}</td>
                  <td className="py-3 text-gray-600">{school._count.users}</td>
                  <td className="py-3 text-gray-600">{school._count.classes}</td>
                </tr>
              ))}
            </tbody>
          </table>
        </div>
      </div>
    </div>
  );
}

function SchoolDashboard({ stats, user }) {
  if (!stats) return null;

  const attendanceRate = stats.attendance.total > 0
    ? Math.round((stats.attendance.present / stats.attendance.total) * 100)
    : 0;

  return (
    <div className="space-y-6">
      <div className="flex items-center justify-between">
        <h2 className="text-2xl font-bold text-gray-800">
          مرحبا، {user?.name}
        </h2>
        <span className="text-sm text-gray-500">
          {user?.school?.name}
        </span>
      </div>

      {/* Stats Grid */}
      <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <StatCard
          icon={GraduationCap}
          label="الطلاب"
          value={stats.students}
          color="bg-blue-500"
        />
        <StatCard
          icon={Users}
          label="المعلمين"
          value={stats.teachers}
          color="bg-green-500"
        />
        <StatCard
          icon={BookOpen}
          label="الفصول"
          value={stats.classes}
          color="bg-purple-500"
        />
        <StatCard
          icon={ClipboardList}
          label="المواد"
          value={stats.subjects}
          color="bg-orange-500"
        />
      </div>

      {/* Attendance & Announcements */}
      <div className="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {/* Today's Attendance */}
        <div className="card">
          <h3 className="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
            <Calendar size={20} />
            حضور اليوم
          </h3>
          {stats.attendance.total > 0 ? (
            <div className="space-y-4">
              <div className="flex items-center justify-center">
                <div className="relative w-32 h-32">
                  <svg className="w-full h-full transform -rotate-90" viewBox="0 0 36 36">
                    <path
                      d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"
                      fill="none"
                      stroke="#e5e7eb"
                      strokeWidth="3"
                    />
                    <path
                      d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"
                      fill="none"
                      stroke="#22c55e"
                      strokeWidth="3"
                      strokeDasharray={`${attendanceRate}, 100`}
                    />
                  </svg>
                  <div className="absolute inset-0 flex items-center justify-center">
                    <span className="text-2xl font-bold text-gray-800">{attendanceRate}%</span>
                  </div>
                </div>
              </div>
              <div className="grid grid-cols-3 gap-4 text-center">
                <div className="bg-green-50 rounded-lg p-3">
                  <p className="text-2xl font-bold text-green-600">{stats.attendance.present}</p>
                  <p className="text-xs text-green-700">حاضر</p>
                </div>
                <div className="bg-red-50 rounded-lg p-3">
                  <p className="text-2xl font-bold text-red-600">{stats.attendance.absent}</p>
                  <p className="text-xs text-red-700">غائب</p>
                </div>
                <div className="bg-yellow-50 rounded-lg p-3">
                  <p className="text-2xl font-bold text-yellow-600">{stats.attendance.late}</p>
                  <p className="text-xs text-yellow-700">متأخر</p>
                </div>
              </div>
            </div>
          ) : (
            <p className="text-gray-500 text-center py-8">لا توجد بيانات حضور لليوم</p>
          )}
        </div>

        {/* Recent Announcements */}
        <div className="card">
          <h3 className="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
            <Megaphone size={20} />
            آخر الإعلانات
          </h3>
          {stats.recentAnnouncements?.length > 0 ? (
            <div className="space-y-3">
              {stats.recentAnnouncements.map((a) => (
                <div key={a.id} className="border-r-4 border-blue-500 bg-gray-50 rounded-lg p-4">
                  <div className="flex items-center justify-between mb-1">
                    <h4 className="font-medium text-gray-800">{a.title}</h4>
                    <span className={`text-xs px-2 py-1 rounded-full ${
                      a.priority === 'HIGH' ? 'bg-red-100 text-red-700' :
                      a.priority === 'URGENT' ? 'bg-red-200 text-red-800' :
                      'bg-blue-100 text-blue-700'
                    }`}>
                      {a.priority === 'HIGH' ? 'مهم' : a.priority === 'URGENT' ? 'عاجل' : 'عادي'}
                    </span>
                  </div>
                  <p className="text-sm text-gray-600 line-clamp-2">{a.content}</p>
                  <p className="text-xs text-gray-400 mt-2">
                    {new Date(a.createdAt).toLocaleDateString('ar-SA')}
                  </p>
                </div>
              ))}
            </div>
          ) : (
            <p className="text-gray-500 text-center py-8">لا توجد إعلانات</p>
          )}
        </div>
      </div>
    </div>
  );
}

function StatCard({ icon: Icon, label, value, color }) {
  return (
    <div className="stat-card">
      <div className={`${color} text-white p-3 rounded-xl`}>
        <Icon size={24} />
      </div>
      <div>
        <p className="text-3xl font-bold text-gray-800">{value}</p>
        <p className="text-sm text-gray-500">{label}</p>
      </div>
    </div>
  );
}
