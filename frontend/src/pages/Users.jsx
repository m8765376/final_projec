import React, { useState, useEffect } from 'react';
import { usersAPI } from '../api/client';
import { useAuth } from '../context/AuthContext';
import { Plus, Edit2, Trash2, X, Users as UsersIcon } from 'lucide-react';

export default function Users() {
  const { isSuperAdmin, isSchoolAdmin } = useAuth();
  const [users, setUsers] = useState([]);
  const [loading, setLoading] = useState(true);
  const [showForm, setShowForm] = useState(false);
  const [editing, setEditing] = useState(null);
  const [formData, setFormData] = useState({ name: '', email: '', password: '', role: 'TEACHER', phone: '' });

  useEffect(() => { loadData(); }, []);

  const loadData = async () => {
    try {
      const res = await usersAPI.list();
      setUsers(res.data.data);
    } catch (error) { console.error(error); } finally { setLoading(false); }
  };

  const handleSubmit = async (e) => {
    e.preventDefault();
    try {
      if (editing) {
        const data = { ...formData };
        if (!data.password) delete data.password;
        await usersAPI.update(editing.id, data);
      } else {
        await usersAPI.create(formData);
      }
      setShowForm(false); setEditing(null); loadData();
    } catch (error) { alert(error.response?.data?.message || 'حدث خطأ'); }
  };

  const handleEdit = (u) => {
    setEditing(u);
    setFormData({ name: u.name, email: u.email, password: '', role: u.role, phone: u.phone || '' });
    setShowForm(true);
  };

  const handleDelete = async (id) => {
    if (!confirm('هل أنت متأكد من حذف هذا المستخدم؟')) return;
    try { await usersAPI.delete(id); loadData(); } catch { alert('حدث خطأ'); }
  };

  const roleLabels = { SUPER_ADMIN: 'مدير النظام', SCHOOL_ADMIN: 'مدير المدرسة', TEACHER: 'معلم', STUDENT: 'طالب' };
  const roleColors = { SUPER_ADMIN: 'bg-red-100 text-red-700', SCHOOL_ADMIN: 'bg-purple-100 text-purple-700', TEACHER: 'bg-blue-100 text-blue-700', STUDENT: 'bg-green-100 text-green-700' };

  if (loading) return <div className="flex items-center justify-center h-64"><div className="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600" /></div>;

  return (
    <div className="space-y-6">
      <div className="flex items-center justify-between">
        <h2 className="text-2xl font-bold text-gray-800">إدارة المستخدمين</h2>
        <button onClick={() => { setEditing(null); setFormData({ name: '', email: '', password: '', role: 'TEACHER', phone: '' }); setShowForm(true); }} className="btn-primary flex items-center gap-2">
          <Plus size={20} /> إضافة مستخدم
        </button>
      </div>

      <div className="card overflow-x-auto">
        <table className="w-full text-sm">
          <thead>
            <tr className="text-right border-b border-gray-200">
              <th className="pb-3 font-medium text-gray-500">المستخدم</th>
              <th className="pb-3 font-medium text-gray-500">البريد</th>
              <th className="pb-3 font-medium text-gray-500">الدور</th>
              <th className="pb-3 font-medium text-gray-500">المدرسة</th>
              <th className="pb-3 font-medium text-gray-500">الحالة</th>
              <th className="pb-3 font-medium text-gray-500">إجراءات</th>
            </tr>
          </thead>
          <tbody>
            {users.map((u) => (
              <tr key={u.id} className="border-b border-gray-50 hover:bg-gray-50">
                <td className="py-3">
                  <div className="flex items-center gap-3">
                    <div className="w-9 h-9 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 font-bold text-sm">{u.name.charAt(0)}</div>
                    <span className="font-medium text-gray-800">{u.name}</span>
                  </div>
                </td>
                <td className="py-3 text-gray-600 font-mono text-xs" dir="ltr">{u.email}</td>
                <td className="py-3"><span className={`text-xs px-2 py-1 rounded-full ${roleColors[u.role]}`}>{roleLabels[u.role]}</span></td>
                <td className="py-3 text-gray-600">{u.school?.name || '-'}</td>
                <td className="py-3"><span className={`text-xs px-2 py-1 rounded-full ${u.isActive ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'}`}>{u.isActive ? 'نشط' : 'غير نشط'}</span></td>
                <td className="py-3">
                  <div className="flex gap-1">
                    <button onClick={() => handleEdit(u)} className="p-1.5 text-blue-600 hover:bg-blue-50 rounded"><Edit2 size={16} /></button>
                    <button onClick={() => handleDelete(u.id)} className="p-1.5 text-red-600 hover:bg-red-50 rounded"><Trash2 size={16} /></button>
                  </div>
                </td>
              </tr>
            ))}
          </tbody>
        </table>
        {users.length === 0 && <div className="text-center py-12"><UsersIcon size={48} className="mx-auto text-gray-300 mb-4" /><p className="text-gray-500">لا يوجد مستخدمين</p></div>}
      </div>

      {showForm && (
        <div className="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
          <div className="bg-white rounded-2xl w-full max-w-lg">
            <div className="flex items-center justify-between p-6 border-b">
              <h3 className="text-lg font-bold">{editing ? 'تعديل المستخدم' : 'إضافة مستخدم جديد'}</h3>
              <button onClick={() => setShowForm(false)} className="text-gray-400 hover:text-gray-600"><X size={24} /></button>
            </div>
            <form onSubmit={handleSubmit} className="p-6 space-y-4">
              <div><label className="block text-sm font-medium text-gray-700 mb-1">الاسم *</label><input type="text" value={formData.name} onChange={(e) => setFormData({ ...formData, name: e.target.value })} className="input-field" required /></div>
              <div><label className="block text-sm font-medium text-gray-700 mb-1">البريد الإلكتروني *</label><input type="email" value={formData.email} onChange={(e) => setFormData({ ...formData, email: e.target.value })} className="input-field" required dir="ltr" /></div>
              <div><label className="block text-sm font-medium text-gray-700 mb-1">{editing ? 'كلمة المرور (اتركها فارغة لعدم التغيير)' : 'كلمة المرور *'}</label><input type="password" value={formData.password} onChange={(e) => setFormData({ ...formData, password: e.target.value })} className="input-field" required={!editing} minLength={6} dir="ltr" /></div>
              <div><label className="block text-sm font-medium text-gray-700 mb-1">الدور *</label><select value={formData.role} onChange={(e) => setFormData({ ...formData, role: e.target.value })} className="input-field">
                {isSuperAdmin && <option value="SCHOOL_ADMIN">مدير مدرسة</option>}
                <option value="TEACHER">معلم</option>
                <option value="STUDENT">طالب</option>
              </select></div>
              <div><label className="block text-sm font-medium text-gray-700 mb-1">الهاتف</label><input type="tel" value={formData.phone} onChange={(e) => setFormData({ ...formData, phone: e.target.value })} className="input-field" dir="ltr" /></div>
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
