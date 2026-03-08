import React, { useState, useEffect } from 'react';
import { classesAPI, usersAPI } from '../api/client';
import { useAuth } from '../context/AuthContext';
import { Plus, Edit2, Trash2, X, BookOpen } from 'lucide-react';

export default function Classes() {
  const { isSuperAdmin, isSchoolAdmin } = useAuth();
  const [classes, setClasses] = useState([]);
  const [teachers, setTeachers] = useState([]);
  const [loading, setLoading] = useState(true);
  const [showForm, setShowForm] = useState(false);
  const [editingClass, setEditingClass] = useState(null);
  const [formData, setFormData] = useState({
    name: '', grade: '', section: '', teacherId: '', academicYear: '2024-2025', capacity: 30,
  });

  useEffect(() => { loadData(); }, []);

  const loadData = async () => {
    try {
      const [classesRes, teachersRes] = await Promise.all([
        classesAPI.list(),
        usersAPI.list({ role: 'TEACHER' }),
      ]);
      setClasses(classesRes.data.data);
      setTeachers(teachersRes.data.data);
    } catch (error) {
      console.error('Failed to load data:', error);
    } finally {
      setLoading(false);
    }
  };

  const handleSubmit = async (e) => {
    e.preventDefault();
    try {
      const data = { ...formData, capacity: parseInt(formData.capacity) };
      if (!data.teacherId) delete data.teacherId;
      if (editingClass) {
        await classesAPI.update(editingClass.id, data);
      } else {
        await classesAPI.create(data);
      }
      setShowForm(false);
      setEditingClass(null);
      loadData();
    } catch (error) {
      alert(error.response?.data?.message || 'حدث خطأ');
    }
  };

  const handleEdit = (cls) => {
    setEditingClass(cls);
    setFormData({
      name: cls.name, grade: cls.grade, section: cls.section || '',
      teacherId: cls.teacherId || '', academicYear: cls.academicYear || '2024-2025',
      capacity: cls.capacity || 30,
    });
    setShowForm(true);
  };

  const handleDelete = async (id) => {
    if (!confirm('هل أنت متأكد من حذف هذا الفصل؟')) return;
    try {
      await classesAPI.delete(id);
      loadData();
    } catch (error) {
      alert('حدث خطأ في الحذف');
    }
  };

  const canEdit = isSuperAdmin || isSchoolAdmin;

  if (loading) {
    return <div className="flex items-center justify-center h-64"><div className="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600" /></div>;
  }

  return (
    <div className="space-y-6">
      <div className="flex items-center justify-between">
        <h2 className="text-2xl font-bold text-gray-800">إدارة الفصول</h2>
        {canEdit && (
          <button onClick={() => { setEditingClass(null); setFormData({ name: '', grade: '', section: '', teacherId: '', academicYear: '2024-2025', capacity: 30 }); setShowForm(true); }} className="btn-primary flex items-center gap-2">
            <Plus size={20} /> إضافة فصل
          </button>
        )}
      </div>

      <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        {classes.map((cls) => (
          <div key={cls.id} className="card hover:shadow-md transition-shadow">
            <div className="flex items-start justify-between mb-3">
              <div className="flex items-center gap-3">
                <div className="w-12 h-12 rounded-xl bg-purple-100 flex items-center justify-center">
                  <BookOpen size={24} className="text-purple-600" />
                </div>
                <div>
                  <h3 className="font-bold text-gray-800">{cls.name}</h3>
                  <p className="text-sm text-gray-500">{cls.grade} {cls.section ? `- ${cls.section}` : ''}</p>
                </div>
              </div>
            </div>
            <div className="space-y-2 text-sm text-gray-600 mb-4">
              <p><span className="font-medium">المعلم:</span> {cls.teacher?.name || 'غير محدد'}</p>
              <p><span className="font-medium">العام الدراسي:</span> {cls.academicYear || '-'}</p>
              <div className="flex gap-4">
                <span className="bg-blue-50 text-blue-700 px-2 py-1 rounded text-xs">{cls._count?.students || 0} طالب</span>
                <span className="bg-green-50 text-green-700 px-2 py-1 rounded text-xs">{cls._count?.subjects || 0} مادة</span>
              </div>
            </div>
            {canEdit && (
              <div className="flex gap-2 pt-3 border-t border-gray-100">
                <button onClick={() => handleEdit(cls)} className="btn-secondary flex-1 flex items-center justify-center gap-1 text-sm">
                  <Edit2 size={16} /> تعديل
                </button>
                <button onClick={() => handleDelete(cls.id)} className="btn-danger flex-1 flex items-center justify-center gap-1 text-sm">
                  <Trash2 size={16} /> حذف
                </button>
              </div>
            )}
          </div>
        ))}
      </div>

      {classes.length === 0 && (
        <div className="text-center py-12">
          <BookOpen size={48} className="mx-auto text-gray-300 mb-4" />
          <p className="text-gray-500">لا توجد فصول</p>
        </div>
      )}

      {showForm && (
        <div className="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
          <div className="bg-white rounded-2xl w-full max-w-lg">
            <div className="flex items-center justify-between p-6 border-b">
              <h3 className="text-lg font-bold">{editingClass ? 'تعديل الفصل' : 'إضافة فصل جديد'}</h3>
              <button onClick={() => setShowForm(false)} className="text-gray-400 hover:text-gray-600"><X size={24} /></button>
            </div>
            <form onSubmit={handleSubmit} className="p-6 space-y-4">
              <div className="grid grid-cols-2 gap-4">
                <div>
                  <label className="block text-sm font-medium text-gray-700 mb-1">اسم الفصل *</label>
                  <input type="text" value={formData.name} onChange={(e) => setFormData({ ...formData, name: e.target.value })} className="input-field" required />
                </div>
                <div>
                  <label className="block text-sm font-medium text-gray-700 mb-1">المرحلة *</label>
                  <input type="text" value={formData.grade} onChange={(e) => setFormData({ ...formData, grade: e.target.value })} className="input-field" required placeholder="مثال: الصف الأول" />
                </div>
                <div>
                  <label className="block text-sm font-medium text-gray-700 mb-1">الشعبة</label>
                  <input type="text" value={formData.section} onChange={(e) => setFormData({ ...formData, section: e.target.value })} className="input-field" placeholder="مثال: أ" />
                </div>
                <div>
                  <label className="block text-sm font-medium text-gray-700 mb-1">السعة</label>
                  <input type="number" value={formData.capacity} onChange={(e) => setFormData({ ...formData, capacity: e.target.value })} className="input-field" min="1" />
                </div>
              </div>
              <div>
                <label className="block text-sm font-medium text-gray-700 mb-1">المعلم المسؤول</label>
                <select value={formData.teacherId} onChange={(e) => setFormData({ ...formData, teacherId: e.target.value })} className="input-field">
                  <option value="">غير محدد</option>
                  {teachers.map((t) => <option key={t.id} value={t.id}>{t.name}</option>)}
                </select>
              </div>
              <div>
                <label className="block text-sm font-medium text-gray-700 mb-1">العام الدراسي</label>
                <input type="text" value={formData.academicYear} onChange={(e) => setFormData({ ...formData, academicYear: e.target.value })} className="input-field" dir="ltr" />
              </div>
              <div className="flex gap-3 pt-4">
                <button type="submit" className="btn-primary flex-1">{editingClass ? 'تحديث' : 'إضافة'}</button>
                <button type="button" onClick={() => setShowForm(false)} className="btn-secondary">إلغاء</button>
              </div>
            </form>
          </div>
        </div>
      )}
    </div>
  );
}
