import React, { useState, useEffect } from 'react';
import { schoolsAPI } from '../api/client';
import { useAuth } from '../context/AuthContext';
import { Plus, Edit2, Trash2, X, School } from 'lucide-react';

export default function Schools() {
  const { isSuperAdmin } = useAuth();
  const [schools, setSchools] = useState([]);
  const [loading, setLoading] = useState(true);
  const [showForm, setShowForm] = useState(false);
  const [editingSchool, setEditingSchool] = useState(null);
  const [formData, setFormData] = useState({
    name: '', nameAr: '', code: '', address: '', phone: '', email: '',
    website: '', primaryColor: '#1a56db', secondaryColor: '#7e3af2',
  });

  useEffect(() => {
    loadSchools();
  }, []);

  const loadSchools = async () => {
    try {
      const res = await schoolsAPI.list();
      setSchools(res.data.data);
    } catch (error) {
      console.error('Failed to load schools:', error);
    } finally {
      setLoading(false);
    }
  };

  const handleSubmit = async (e) => {
    e.preventDefault();
    try {
      if (editingSchool) {
        await schoolsAPI.update(editingSchool.id, formData);
      } else {
        await schoolsAPI.create(formData);
      }
      setShowForm(false);
      setEditingSchool(null);
      resetForm();
      loadSchools();
    } catch (error) {
      alert(error.response?.data?.message || 'حدث خطأ');
    }
  };

  const handleEdit = (school) => {
    setEditingSchool(school);
    setFormData({
      name: school.name, nameAr: school.nameAr || '', code: school.code,
      address: school.address || '', phone: school.phone || '', email: school.email || '',
      website: school.website || '', primaryColor: school.primaryColor || '#1a56db',
      secondaryColor: school.secondaryColor || '#7e3af2',
    });
    setShowForm(true);
  };

  const handleDelete = async (id) => {
    if (!confirm('هل أنت متأكد من حذف هذه المدرسة؟ سيتم حذف جميع البيانات المرتبطة.')) return;
    try {
      await schoolsAPI.delete(id);
      loadSchools();
    } catch (error) {
      alert('حدث خطأ في الحذف');
    }
  };

  const resetForm = () => {
    setFormData({
      name: '', nameAr: '', code: '', address: '', phone: '', email: '',
      website: '', primaryColor: '#1a56db', secondaryColor: '#7e3af2',
    });
  };

  if (!isSuperAdmin) {
    return <div className="text-center py-12 text-gray-500">ليس لديك صلاحية الوصول</div>;
  }

  if (loading) {
    return (
      <div className="flex items-center justify-center h-64">
        <div className="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600" />
      </div>
    );
  }

  return (
    <div className="space-y-6">
      <div className="flex items-center justify-between">
        <h2 className="text-2xl font-bold text-gray-800">إدارة المدارس</h2>
        <button
          onClick={() => { resetForm(); setEditingSchool(null); setShowForm(true); }}
          className="btn-primary flex items-center gap-2"
        >
          <Plus size={20} />
          إضافة مدرسة
        </button>
      </div>

      {/* Schools Grid */}
      <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        {schools.map((school) => (
          <div key={school.id} className="card hover:shadow-md transition-shadow">
            <div className="flex items-start justify-between mb-4">
              <div className="flex items-center gap-3">
                <div
                  className="w-12 h-12 rounded-xl flex items-center justify-center text-white font-bold text-lg"
                  style={{ backgroundColor: school.primaryColor || '#3b82f6' }}
                >
                  {school.name.charAt(0)}
                </div>
                <div>
                  <h3 className="font-bold text-gray-800">{school.name}</h3>
                  {school.nameAr && <p className="text-sm text-gray-500">{school.nameAr}</p>}
                </div>
              </div>
              <span className={`text-xs px-2 py-1 rounded-full ${
                school.isActive ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'
              }`}>
                {school.isActive ? 'نشط' : 'معطل'}
              </span>
            </div>

            <div className="space-y-2 text-sm text-gray-600 mb-4">
              <p><span className="font-medium">الرمز:</span> {school.code}</p>
              {school.email && <p><span className="font-medium">البريد:</span> {school.email}</p>}
              {school.phone && <p><span className="font-medium">الهاتف:</span> {school.phone}</p>}
            </div>

            <div className="grid grid-cols-3 gap-2 text-center mb-4">
              <div className="bg-blue-50 rounded-lg p-2">
                <p className="text-lg font-bold text-blue-600">{school._count?.students || 0}</p>
                <p className="text-xs text-blue-700">طالب</p>
              </div>
              <div className="bg-green-50 rounded-lg p-2">
                <p className="text-lg font-bold text-green-600">{school._count?.users || 0}</p>
                <p className="text-xs text-green-700">مستخدم</p>
              </div>
              <div className="bg-purple-50 rounded-lg p-2">
                <p className="text-lg font-bold text-purple-600">{school._count?.classes || 0}</p>
                <p className="text-xs text-purple-700">فصل</p>
              </div>
            </div>

            <div className="flex gap-2 pt-4 border-t border-gray-100">
              <button onClick={() => handleEdit(school)} className="btn-secondary flex-1 flex items-center justify-center gap-1 text-sm">
                <Edit2 size={16} /> تعديل
              </button>
              <button onClick={() => handleDelete(school.id)} className="btn-danger flex-1 flex items-center justify-center gap-1 text-sm">
                <Trash2 size={16} /> حذف
              </button>
            </div>
          </div>
        ))}
      </div>

      {schools.length === 0 && (
        <div className="text-center py-12">
          <School size={48} className="mx-auto text-gray-300 mb-4" />
          <p className="text-gray-500">لا توجد مدارس مسجلة بعد</p>
        </div>
      )}

      {/* Form Modal */}
      {showForm && (
        <div className="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
          <div className="bg-white rounded-2xl w-full max-w-2xl max-h-[90vh] overflow-y-auto">
            <div className="flex items-center justify-between p-6 border-b">
              <h3 className="text-lg font-bold">{editingSchool ? 'تعديل المدرسة' : 'إضافة مدرسة جديدة'}</h3>
              <button onClick={() => setShowForm(false)} className="text-gray-400 hover:text-gray-600">
                <X size={24} />
              </button>
            </div>
            <form onSubmit={handleSubmit} className="p-6 space-y-4">
              <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                  <label className="block text-sm font-medium text-gray-700 mb-1">اسم المدرسة (إنجليزي) *</label>
                  <input
                    type="text"
                    value={formData.name}
                    onChange={(e) => setFormData({ ...formData, name: e.target.value })}
                    className="input-field"
                    required
                  />
                </div>
                <div>
                  <label className="block text-sm font-medium text-gray-700 mb-1">اسم المدرسة (عربي)</label>
                  <input
                    type="text"
                    value={formData.nameAr}
                    onChange={(e) => setFormData({ ...formData, nameAr: e.target.value })}
                    className="input-field"
                  />
                </div>
                <div>
                  <label className="block text-sm font-medium text-gray-700 mb-1">رمز المدرسة *</label>
                  <input
                    type="text"
                    value={formData.code}
                    onChange={(e) => setFormData({ ...formData, code: e.target.value.toUpperCase() })}
                    className="input-field"
                    required
                    disabled={!!editingSchool}
                    dir="ltr"
                  />
                </div>
                <div>
                  <label className="block text-sm font-medium text-gray-700 mb-1">البريد الإلكتروني</label>
                  <input
                    type="email"
                    value={formData.email}
                    onChange={(e) => setFormData({ ...formData, email: e.target.value })}
                    className="input-field"
                    dir="ltr"
                  />
                </div>
                <div>
                  <label className="block text-sm font-medium text-gray-700 mb-1">الهاتف</label>
                  <input
                    type="tel"
                    value={formData.phone}
                    onChange={(e) => setFormData({ ...formData, phone: e.target.value })}
                    className="input-field"
                    dir="ltr"
                  />
                </div>
                <div>
                  <label className="block text-sm font-medium text-gray-700 mb-1">الموقع الإلكتروني</label>
                  <input
                    type="url"
                    value={formData.website}
                    onChange={(e) => setFormData({ ...formData, website: e.target.value })}
                    className="input-field"
                    dir="ltr"
                  />
                </div>
              </div>
              <div>
                <label className="block text-sm font-medium text-gray-700 mb-1">العنوان</label>
                <input
                  type="text"
                  value={formData.address}
                  onChange={(e) => setFormData({ ...formData, address: e.target.value })}
                  className="input-field"
                />
              </div>
              <div className="grid grid-cols-2 gap-4">
                <div>
                  <label className="block text-sm font-medium text-gray-700 mb-1">اللون الرئيسي</label>
                  <div className="flex items-center gap-2">
                    <input
                      type="color"
                      value={formData.primaryColor}
                      onChange={(e) => setFormData({ ...formData, primaryColor: e.target.value })}
                      className="h-10 w-16 rounded border cursor-pointer"
                    />
                    <span className="text-sm text-gray-500 font-mono">{formData.primaryColor}</span>
                  </div>
                </div>
                <div>
                  <label className="block text-sm font-medium text-gray-700 mb-1">اللون الثانوي</label>
                  <div className="flex items-center gap-2">
                    <input
                      type="color"
                      value={formData.secondaryColor}
                      onChange={(e) => setFormData({ ...formData, secondaryColor: e.target.value })}
                      className="h-10 w-16 rounded border cursor-pointer"
                    />
                    <span className="text-sm text-gray-500 font-mono">{formData.secondaryColor}</span>
                  </div>
                </div>
              </div>
              <div className="flex gap-3 pt-4">
                <button type="submit" className="btn-primary flex-1">
                  {editingSchool ? 'تحديث' : 'إضافة'}
                </button>
                <button type="button" onClick={() => setShowForm(false)} className="btn-secondary">
                  إلغاء
                </button>
              </div>
            </form>
          </div>
        </div>
      )}
    </div>
  );
}
