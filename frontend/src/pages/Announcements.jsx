import React, { useState, useEffect } from 'react';
import { announcementsAPI } from '../api/client';
import { useAuth } from '../context/AuthContext';
import { Plus, Edit2, Trash2, X, Megaphone } from 'lucide-react';

export default function Announcements() {
  const { isSuperAdmin, isSchoolAdmin } = useAuth();
  const [announcements, setAnnouncements] = useState([]);
  const [loading, setLoading] = useState(true);
  const [showForm, setShowForm] = useState(false);
  const [editing, setEditing] = useState(null);
  const [formData, setFormData] = useState({ title: '', content: '', priority: 'NORMAL' });

  const canEdit = isSuperAdmin || isSchoolAdmin;

  useEffect(() => { loadData(); }, []);

  const loadData = async () => {
    try {
      const res = await announcementsAPI.list();
      setAnnouncements(res.data.data);
    } catch (error) { console.error(error); } finally { setLoading(false); }
  };

  const handleSubmit = async (e) => {
    e.preventDefault();
    try {
      if (editing) { await announcementsAPI.update(editing.id, formData); }
      else { await announcementsAPI.create(formData); }
      setShowForm(false); setEditing(null); loadData();
    } catch (error) { alert(error.response?.data?.message || 'حدث خطأ'); }
  };

  const handleDelete = async (id) => {
    if (!confirm('هل أنت متأكد؟')) return;
    try { await announcementsAPI.delete(id); loadData(); } catch { alert('حدث خطأ'); }
  };

  const priorityLabels = { LOW: 'منخفض', NORMAL: 'عادي', HIGH: 'مهم', URGENT: 'عاجل' };
  const priorityColors = { LOW: 'bg-gray-100 text-gray-600', NORMAL: 'bg-blue-100 text-blue-700', HIGH: 'bg-orange-100 text-orange-700', URGENT: 'bg-red-100 text-red-700' };

  if (loading) return <div className="flex items-center justify-center h-64"><div className="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600" /></div>;

  return (
    <div className="space-y-6">
      <div className="flex items-center justify-between">
        <h2 className="text-2xl font-bold text-gray-800">الإعلانات</h2>
        {canEdit && (
          <button onClick={() => { setEditing(null); setFormData({ title: '', content: '', priority: 'NORMAL' }); setShowForm(true); }} className="btn-primary flex items-center gap-2">
            <Plus size={20} /> إعلان جديد
          </button>
        )}
      </div>

      <div className="space-y-4">
        {announcements.map((a) => (
          <div key={a.id} className="card border-r-4" style={{ borderRightColor: a.priority === 'URGENT' ? '#ef4444' : a.priority === 'HIGH' ? '#f97316' : '#3b82f6' }}>
            <div className="flex items-start justify-between">
              <div className="flex-1">
                <div className="flex items-center gap-2 mb-2">
                  <h3 className="text-lg font-bold text-gray-800">{a.title}</h3>
                  <span className={`text-xs px-2 py-0.5 rounded-full ${priorityColors[a.priority]}`}>{priorityLabels[a.priority]}</span>
                </div>
                <p className="text-gray-600 whitespace-pre-wrap">{a.content}</p>
                <p className="text-xs text-gray-400 mt-3">{new Date(a.createdAt).toLocaleDateString('ar-SA', { year: 'numeric', month: 'long', day: 'numeric', hour: '2-digit', minute: '2-digit' })}</p>
              </div>
              {canEdit && (
                <div className="flex gap-1 mr-4">
                  <button onClick={() => { setEditing(a); setFormData({ title: a.title, content: a.content, priority: a.priority }); setShowForm(true); }} className="p-1.5 text-blue-600 hover:bg-blue-50 rounded"><Edit2 size={16} /></button>
                  <button onClick={() => handleDelete(a.id)} className="p-1.5 text-red-600 hover:bg-red-50 rounded"><Trash2 size={16} /></button>
                </div>
              )}
            </div>
          </div>
        ))}
      </div>

      {announcements.length === 0 && <div className="text-center py-12"><Megaphone size={48} className="mx-auto text-gray-300 mb-4" /><p className="text-gray-500">لا توجد إعلانات</p></div>}

      {showForm && (
        <div className="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
          <div className="bg-white rounded-2xl w-full max-w-lg">
            <div className="flex items-center justify-between p-6 border-b">
              <h3 className="text-lg font-bold">{editing ? 'تعديل الإعلان' : 'إعلان جديد'}</h3>
              <button onClick={() => setShowForm(false)} className="text-gray-400 hover:text-gray-600"><X size={24} /></button>
            </div>
            <form onSubmit={handleSubmit} className="p-6 space-y-4">
              <div><label className="block text-sm font-medium text-gray-700 mb-1">العنوان *</label><input type="text" value={formData.title} onChange={(e) => setFormData({ ...formData, title: e.target.value })} className="input-field" required /></div>
              <div><label className="block text-sm font-medium text-gray-700 mb-1">المحتوى *</label><textarea value={formData.content} onChange={(e) => setFormData({ ...formData, content: e.target.value })} className="input-field" rows={4} required /></div>
              <div><label className="block text-sm font-medium text-gray-700 mb-1">الأولوية</label><select value={formData.priority} onChange={(e) => setFormData({ ...formData, priority: e.target.value })} className="input-field"><option value="LOW">منخفض</option><option value="NORMAL">عادي</option><option value="HIGH">مهم</option><option value="URGENT">عاجل</option></select></div>
              <div className="flex gap-3 pt-4">
                <button type="submit" className="btn-primary flex-1">{editing ? 'تحديث' : 'نشر'}</button>
                <button type="button" onClick={() => setShowForm(false)} className="btn-secondary">إلغاء</button>
              </div>
            </form>
          </div>
        </div>
      )}
    </div>
  );
}
