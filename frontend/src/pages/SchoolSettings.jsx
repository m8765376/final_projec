import React, { useState, useEffect } from 'react';
import { schoolsAPI } from '../api/client';
import { useAuth } from '../context/AuthContext';
import { Save, Settings } from 'lucide-react';

export default function SchoolSettings() {
  const { user, isSuperAdmin, isSchoolAdmin } = useAuth();
  const [school, setSchool] = useState(null);
  const [loading, setLoading] = useState(true);
  const [saving, setSaving] = useState(false);
  const [formData, setFormData] = useState({
    name: '', nameAr: '', address: '', phone: '', email: '',
    website: '', primaryColor: '#1a56db', secondaryColor: '#7e3af2',
  });

  useEffect(() => {
    if (user?.schoolId) loadSchool();
    else setLoading(false);
  }, [user]);

  const loadSchool = async () => {
    try {
      const res = await schoolsAPI.get(user.schoolId);
      const s = res.data.data;
      setSchool(s);
      setFormData({
        name: s.name, nameAr: s.nameAr || '', address: s.address || '',
        phone: s.phone || '', email: s.email || '', website: s.website || '',
        primaryColor: s.primaryColor || '#1a56db', secondaryColor: s.secondaryColor || '#7e3af2',
      });
    } catch (error) { console.error(error); } finally { setLoading(false); }
  };

  const handleSubmit = async (e) => {
    e.preventDefault();
    setSaving(true);
    try {
      await schoolsAPI.update(user.schoolId, formData);
      alert('تم تحديث الإعدادات بنجاح');
    } catch (error) {
      alert('حدث خطأ في التحديث');
    } finally {
      setSaving(false);
    }
  };

  if (loading) return <div className="flex items-center justify-center h-64"><div className="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600" /></div>;

  if (!user?.schoolId) {
    return (
      <div className="text-center py-12">
        <Settings size={48} className="mx-auto text-gray-300 mb-4" />
        <p className="text-gray-500">لا توجد مدرسة مرتبطة بحسابك</p>
      </div>
    );
  }

  return (
    <div className="space-y-6">
      <h2 className="text-2xl font-bold text-gray-800">إعدادات المدرسة</h2>

      <div className="max-w-2xl">
        {/* School Preview */}
        <div className="card mb-6" style={{ borderTop: `4px solid ${formData.primaryColor}` }}>
          <div className="flex items-center gap-4">
            <div className="w-16 h-16 rounded-xl flex items-center justify-center text-white text-2xl font-bold" style={{ backgroundColor: formData.primaryColor }}>
              {formData.name.charAt(0)}
            </div>
            <div>
              <h3 className="text-xl font-bold" style={{ color: formData.primaryColor }}>{formData.name || 'اسم المدرسة'}</h3>
              {formData.nameAr && <p className="text-gray-500">{formData.nameAr}</p>}
              <p className="text-sm text-gray-400 font-mono">{school?.code}</p>
            </div>
          </div>
        </div>

        <form onSubmit={handleSubmit} className="card space-y-5">
          <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
              <label className="block text-sm font-medium text-gray-700 mb-1">اسم المدرسة (إنجليزي)</label>
              <input type="text" value={formData.name} onChange={(e) => setFormData({ ...formData, name: e.target.value })} className="input-field" />
            </div>
            <div>
              <label className="block text-sm font-medium text-gray-700 mb-1">اسم المدرسة (عربي)</label>
              <input type="text" value={formData.nameAr} onChange={(e) => setFormData({ ...formData, nameAr: e.target.value })} className="input-field" />
            </div>
            <div>
              <label className="block text-sm font-medium text-gray-700 mb-1">البريد الإلكتروني</label>
              <input type="email" value={formData.email} onChange={(e) => setFormData({ ...formData, email: e.target.value })} className="input-field" dir="ltr" />
            </div>
            <div>
              <label className="block text-sm font-medium text-gray-700 mb-1">الهاتف</label>
              <input type="tel" value={formData.phone} onChange={(e) => setFormData({ ...formData, phone: e.target.value })} className="input-field" dir="ltr" />
            </div>
            <div>
              <label className="block text-sm font-medium text-gray-700 mb-1">الموقع الإلكتروني</label>
              <input type="url" value={formData.website} onChange={(e) => setFormData({ ...formData, website: e.target.value })} className="input-field" dir="ltr" />
            </div>
          </div>
          <div>
            <label className="block text-sm font-medium text-gray-700 mb-1">العنوان</label>
            <input type="text" value={formData.address} onChange={(e) => setFormData({ ...formData, address: e.target.value })} className="input-field" />
          </div>

          <hr />
          <h4 className="font-bold text-gray-700">تخصيص الألوان</h4>
          <div className="grid grid-cols-2 gap-4">
            <div>
              <label className="block text-sm font-medium text-gray-700 mb-1">اللون الرئيسي</label>
              <div className="flex items-center gap-3">
                <input type="color" value={formData.primaryColor} onChange={(e) => setFormData({ ...formData, primaryColor: e.target.value })} className="h-10 w-16 rounded border cursor-pointer" />
                <span className="text-sm text-gray-500 font-mono">{formData.primaryColor}</span>
              </div>
            </div>
            <div>
              <label className="block text-sm font-medium text-gray-700 mb-1">اللون الثانوي</label>
              <div className="flex items-center gap-3">
                <input type="color" value={formData.secondaryColor} onChange={(e) => setFormData({ ...formData, secondaryColor: e.target.value })} className="h-10 w-16 rounded border cursor-pointer" />
                <span className="text-sm text-gray-500 font-mono">{formData.secondaryColor}</span>
              </div>
            </div>
          </div>

          <div className="pt-4">
            <button type="submit" disabled={saving} className="btn-primary flex items-center gap-2">
              <Save size={18} />
              {saving ? 'جاري الحفظ...' : 'حفظ التغييرات'}
            </button>
          </div>
        </form>
      </div>
    </div>
  );
}
