import React, { useState, useEffect } from 'react';
import { subjectsAPI, classesAPI, usersAPI } from '../api/client';
import { useAuth } from '../context/AuthContext';
import { Plus, Edit2, Trash2, X, ClipboardList } from 'lucide-react';

export default function Subjects() {
  const { isSuperAdmin, isSchoolAdmin } = useAuth();
  const [subjects, setSubjects] = useState([]);
  const [classes, setClasses] = useState([]);
  const [teachers, setTeachers] = useState([]);
  const [loading, setLoading] = useState(true);
  const [showForm, setShowForm] = useState(false);
  const [editing, setEditing] = useState(null);
  const [formData, setFormData] = useState({ name: '', nameAr: '', code: '', classId: '', teacherId: '' });

  useEffect(() => { loadData(); }, []);

  const loadData = async () => {
    try {
      const [subRes, clsRes, tchRes] = await Promise.all([
        subjectsAPI.list(), classesAPI.list(), usersAPI.list({ role: 'TEACHER' }),
      ]);
      setSubjects(subRes.data.data);
      setClasses(clsRes.data.data);
      setTeachers(tchRes.data.data);
    } catch (error) { console.error(error); } finally { setLoading(false); }
  };

  const handleSubmit = async (e) => {
    e.preventDefault();
    try {
      const data = { ...formData };
      if (!data.classId) delete data.classId;
      if (!data.teacherId) delete data.teacherId;
      if (editing) { await subjectsAPI.update(editing.id, data); }
      else { await subjectsAPI.create(data); }
      setShowForm(false); setEditing(null); loadData();
    } catch (error) { alert(error.response?.data?.message || 'حدث خطأ'); }
  };

  const handleEdit = (s) => {
    setEditing(s);
    setFormData({ name: s.name, nameAr: s.nameAr || '', code: s.code || '', classId: s.classId || '', teacherId: s.teacherId || '' });
    setShowForm(true);
  };

  const handleDelete = async (id) => {
    if (!confirm('هل أنت متأكد؟')) return;
    try { await subjectsAPI.delete(id); loadData(); } catch { alert('حدث خطأ'); }
  };

  const canEdit = isSuperAdmin || isSchoolAdmin;

  if (loading) return <div className="flex items-center justify-center h-64"><div className="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600" /></div>;

  return (
    <div className="space-y-6">
      <div className="flex items-center justify-between">
        <h2 className="text-2xl font-bold text-gray-800">إدارة المواد الدراسية</h2>
        {canEdit && (
          <button onClick={() => { setEditing(null); setFormData({ name: '', nameAr: '', code: '', classId: '', teacherId: '' }); setShowForm(true); }} className="btn-primary flex items-center gap-2">
            <Plus size={20} /> إضافة مادة
          </button>
        )}
      </div>

      <div className="card overflow-x-auto">
        <table className="w-full text-sm">
          <thead>
            <tr className="text-right border-b border-gray-200">
              <th className="pb-3 font-medium text-gray-500">المادة</th>
              <th className="pb-3 font-medium text-gray-500">الرمز</th>
              <th className="pb-3 font-medium text-gray-500">الفصل</th>
              <th className="pb-3 font-medium text-gray-500">المعلم</th>
              {canEdit && <th className="pb-3 font-medium text-gray-500">إجراءات</th>}
            </tr>
          </thead>
          <tbody>
            {subjects.map((s) => (
              <tr key={s.id} className="border-b border-gray-50 hover:bg-gray-50">
                <td className="py-3">
                  <p className="font-medium text-gray-800">{s.name}</p>
                  {s.nameAr && <p className="text-xs text-gray-500">{s.nameAr}</p>}
                </td>
                <td className="py-3 font-mono text-gray-600">{s.code || '-'}</td>
                <td className="py-3 text-gray-600">{s.class?.name || '-'}</td>
                <td className="py-3 text-gray-600">{s.teacher?.name || '-'}</td>
                {canEdit && (
                  <td className="py-3">
                    <div className="flex gap-1">
                      <button onClick={() => handleEdit(s)} className="p-1.5 text-blue-600 hover:bg-blue-50 rounded"><Edit2 size={16} /></button>
                      <button onClick={() => handleDelete(s.id)} className="p-1.5 text-red-600 hover:bg-red-50 rounded"><Trash2 size={16} /></button>
                    </div>
                  </td>
                )}
              </tr>
            ))}
          </tbody>
        </table>
        {subjects.length === 0 && <div className="text-center py-12"><ClipboardList size={48} className="mx-auto text-gray-300 mb-4" /><p className="text-gray-500">لا توجد مواد</p></div>}
      </div>

      {showForm && (
        <div className="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
          <div className="bg-white rounded-2xl w-full max-w-lg">
            <div className="flex items-center justify-between p-6 border-b">
              <h3 className="text-lg font-bold">{editing ? 'تعديل المادة' : 'إضافة مادة جديدة'}</h3>
              <button onClick={() => setShowForm(false)} className="text-gray-400 hover:text-gray-600"><X size={24} /></button>
            </div>
            <form onSubmit={handleSubmit} className="p-6 space-y-4">
              <div className="grid grid-cols-2 gap-4">
                <div><label className="block text-sm font-medium text-gray-700 mb-1">اسم المادة (إنجليزي) *</label><input type="text" value={formData.name} onChange={(e) => setFormData({ ...formData, name: e.target.value })} className="input-field" required /></div>
                <div><label className="block text-sm font-medium text-gray-700 mb-1">اسم المادة (عربي)</label><input type="text" value={formData.nameAr} onChange={(e) => setFormData({ ...formData, nameAr: e.target.value })} className="input-field" /></div>
              </div>
              <div><label className="block text-sm font-medium text-gray-700 mb-1">رمز المادة</label><input type="text" value={formData.code} onChange={(e) => setFormData({ ...formData, code: e.target.value })} className="input-field" dir="ltr" /></div>
              <div><label className="block text-sm font-medium text-gray-700 mb-1">الفصل</label><select value={formData.classId} onChange={(e) => setFormData({ ...formData, classId: e.target.value })} className="input-field"><option value="">غير محدد</option>{classes.map((c) => <option key={c.id} value={c.id}>{c.name}</option>)}</select></div>
              <div><label className="block text-sm font-medium text-gray-700 mb-1">المعلم</label><select value={formData.teacherId} onChange={(e) => setFormData({ ...formData, teacherId: e.target.value })} className="input-field"><option value="">غير محدد</option>{teachers.map((t) => <option key={t.id} value={t.id}>{t.name}</option>)}</select></div>
              <div className="flex gap-3 pt-4">
                <button type="submit" className="btn-primary flex-1">{editing ? 'تحديث' : 'إضافة'}</button>
                <button type="button" onClick={() => setShowForm(false)} className="btn-secondary">إلغاء</button>
              </div>
            </form>
          </div>
        </div>
      )}
    </div>
  );
}
