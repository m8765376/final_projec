import React, { useState, useEffect } from 'react';
import { studentsAPI, classesAPI } from '../api/client';
import { Plus, Edit2, Trash2, X, Search, GraduationCap } from 'lucide-react';

export default function Students() {
  const [students, setStudents] = useState([]);
  const [classes, setClasses] = useState([]);
  const [loading, setLoading] = useState(true);
  const [search, setSearch] = useState('');
  const [filterClass, setFilterClass] = useState('');
  const [showForm, setShowForm] = useState(false);
  const [editingStudent, setEditingStudent] = useState(null);
  const [formData, setFormData] = useState({
    name: '', nameAr: '', studentNumber: '', email: '', phone: '',
    dateOfBirth: '', gender: '', guardianName: '', guardianPhone: '',
    guardianEmail: '', address: '', classId: '',
  });

  useEffect(() => {
    loadData();
  }, []);

  const loadData = async () => {
    try {
      const [studentsRes, classesRes] = await Promise.all([
        studentsAPI.list(),
        classesAPI.list(),
      ]);
      setStudents(studentsRes.data.data);
      setClasses(classesRes.data.data);
    } catch (error) {
      console.error('Failed to load data:', error);
    } finally {
      setLoading(false);
    }
  };

  const handleSubmit = async (e) => {
    e.preventDefault();
    try {
      const data = { ...formData };
      if (!data.classId) delete data.classId;
      if (!data.dateOfBirth) delete data.dateOfBirth;

      if (editingStudent) {
        await studentsAPI.update(editingStudent.id, data);
      } else {
        await studentsAPI.create(data);
      }
      setShowForm(false);
      setEditingStudent(null);
      resetForm();
      loadData();
    } catch (error) {
      alert(error.response?.data?.message || 'حدث خطأ');
    }
  };

  const handleEdit = (student) => {
    setEditingStudent(student);
    setFormData({
      name: student.name, nameAr: student.nameAr || '', studentNumber: student.studentNumber,
      email: student.email || '', phone: student.phone || '',
      dateOfBirth: student.dateOfBirth ? student.dateOfBirth.split('T')[0] : '',
      gender: student.gender || '', guardianName: student.guardianName || '',
      guardianPhone: student.guardianPhone || '', guardianEmail: student.guardianEmail || '',
      address: student.address || '', classId: student.classId || '',
    });
    setShowForm(true);
  };

  const handleDelete = async (id) => {
    if (!confirm('هل أنت متأكد من حذف هذا الطالب؟')) return;
    try {
      await studentsAPI.delete(id);
      loadData();
    } catch (error) {
      alert('حدث خطأ في الحذف');
    }
  };

  const resetForm = () => {
    setFormData({
      name: '', nameAr: '', studentNumber: '', email: '', phone: '',
      dateOfBirth: '', gender: '', guardianName: '', guardianPhone: '',
      guardianEmail: '', address: '', classId: '',
    });
  };

  const filteredStudents = students.filter((s) => {
    const matchesSearch = !search || s.name.toLowerCase().includes(search.toLowerCase()) || s.studentNumber.includes(search);
    const matchesClass = !filterClass || s.classId === filterClass;
    return matchesSearch && matchesClass;
  });

  if (loading) {
    return (
      <div className="flex items-center justify-center h-64">
        <div className="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600" />
      </div>
    );
  }

  return (
    <div className="space-y-6">
      <div className="flex items-center justify-between flex-wrap gap-4">
        <h2 className="text-2xl font-bold text-gray-800">إدارة الطلاب</h2>
        <button
          onClick={() => { resetForm(); setEditingStudent(null); setShowForm(true); }}
          className="btn-primary flex items-center gap-2"
        >
          <Plus size={20} />
          إضافة طالب
        </button>
      </div>

      {/* Filters */}
      <div className="card flex flex-wrap gap-4">
        <div className="flex-1 min-w-[200px] relative">
          <Search size={18} className="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400" />
          <input
            type="text"
            value={search}
            onChange={(e) => setSearch(e.target.value)}
            placeholder="بحث بالاسم أو رقم الطالب..."
            className="input-field pr-10"
          />
        </div>
        <select
          value={filterClass}
          onChange={(e) => setFilterClass(e.target.value)}
          className="input-field w-auto min-w-[150px]"
        >
          <option value="">كل الفصول</option>
          {classes.map((c) => (
            <option key={c.id} value={c.id}>{c.name}</option>
          ))}
        </select>
      </div>

      {/* Students Table */}
      <div className="card overflow-x-auto">
        <table className="w-full text-sm">
          <thead>
            <tr className="text-right border-b border-gray-200">
              <th className="pb-3 font-medium text-gray-500">الطالب</th>
              <th className="pb-3 font-medium text-gray-500">رقم الطالب</th>
              <th className="pb-3 font-medium text-gray-500">الفصل</th>
              <th className="pb-3 font-medium text-gray-500">ولي الأمر</th>
              <th className="pb-3 font-medium text-gray-500">الحالة</th>
              <th className="pb-3 font-medium text-gray-500">إجراءات</th>
            </tr>
          </thead>
          <tbody>
            {filteredStudents.map((student) => (
              <tr key={student.id} className="border-b border-gray-50 hover:bg-gray-50">
                <td className="py-3">
                  <div className="flex items-center gap-3">
                    <div className="w-9 h-9 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 font-bold text-sm">
                      {student.name.charAt(0)}
                    </div>
                    <div>
                      <p className="font-medium text-gray-800">{student.name}</p>
                      {student.nameAr && <p className="text-xs text-gray-500">{student.nameAr}</p>}
                    </div>
                  </div>
                </td>
                <td className="py-3 font-mono text-gray-600">{student.studentNumber}</td>
                <td className="py-3 text-gray-600">{student.class?.name || '-'}</td>
                <td className="py-3 text-gray-600">{student.guardianName || '-'}</td>
                <td className="py-3">
                  <span className={`text-xs px-2 py-1 rounded-full ${
                    student.isActive ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'
                  }`}>
                    {student.isActive ? 'نشط' : 'غير نشط'}
                  </span>
                </td>
                <td className="py-3">
                  <div className="flex gap-1">
                    <button onClick={() => handleEdit(student)} className="p-1.5 text-blue-600 hover:bg-blue-50 rounded">
                      <Edit2 size={16} />
                    </button>
                    <button onClick={() => handleDelete(student.id)} className="p-1.5 text-red-600 hover:bg-red-50 rounded">
                      <Trash2 size={16} />
                    </button>
                  </div>
                </td>
              </tr>
            ))}
          </tbody>
        </table>
        {filteredStudents.length === 0 && (
          <div className="text-center py-12">
            <GraduationCap size={48} className="mx-auto text-gray-300 mb-4" />
            <p className="text-gray-500">لا يوجد طلاب</p>
          </div>
        )}
      </div>

      {/* Form Modal */}
      {showForm && (
        <div className="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
          <div className="bg-white rounded-2xl w-full max-w-2xl max-h-[90vh] overflow-y-auto">
            <div className="flex items-center justify-between p-6 border-b">
              <h3 className="text-lg font-bold">{editingStudent ? 'تعديل بيانات الطالب' : 'إضافة طالب جديد'}</h3>
              <button onClick={() => setShowForm(false)} className="text-gray-400 hover:text-gray-600">
                <X size={24} />
              </button>
            </div>
            <form onSubmit={handleSubmit} className="p-6 space-y-4">
              <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                  <label className="block text-sm font-medium text-gray-700 mb-1">اسم الطالب (إنجليزي) *</label>
                  <input type="text" value={formData.name} onChange={(e) => setFormData({ ...formData, name: e.target.value })} className="input-field" required />
                </div>
                <div>
                  <label className="block text-sm font-medium text-gray-700 mb-1">اسم الطالب (عربي)</label>
                  <input type="text" value={formData.nameAr} onChange={(e) => setFormData({ ...formData, nameAr: e.target.value })} className="input-field" />
                </div>
                <div>
                  <label className="block text-sm font-medium text-gray-700 mb-1">رقم الطالب *</label>
                  <input type="text" value={formData.studentNumber} onChange={(e) => setFormData({ ...formData, studentNumber: e.target.value })} className="input-field" required disabled={!!editingStudent} dir="ltr" />
                </div>
                <div>
                  <label className="block text-sm font-medium text-gray-700 mb-1">الفصل</label>
                  <select value={formData.classId} onChange={(e) => setFormData({ ...formData, classId: e.target.value })} className="input-field">
                    <option value="">بدون فصل</option>
                    {classes.map((c) => <option key={c.id} value={c.id}>{c.name}</option>)}
                  </select>
                </div>
                <div>
                  <label className="block text-sm font-medium text-gray-700 mb-1">الجنس</label>
                  <select value={formData.gender} onChange={(e) => setFormData({ ...formData, gender: e.target.value })} className="input-field">
                    <option value="">اختر</option>
                    <option value="MALE">ذكر</option>
                    <option value="FEMALE">أنثى</option>
                  </select>
                </div>
                <div>
                  <label className="block text-sm font-medium text-gray-700 mb-1">تاريخ الميلاد</label>
                  <input type="date" value={formData.dateOfBirth} onChange={(e) => setFormData({ ...formData, dateOfBirth: e.target.value })} className="input-field" dir="ltr" />
                </div>
                <div>
                  <label className="block text-sm font-medium text-gray-700 mb-1">البريد الإلكتروني</label>
                  <input type="email" value={formData.email} onChange={(e) => setFormData({ ...formData, email: e.target.value })} className="input-field" dir="ltr" />
                </div>
                <div>
                  <label className="block text-sm font-medium text-gray-700 mb-1">الهاتف</label>
                  <input type="tel" value={formData.phone} onChange={(e) => setFormData({ ...formData, phone: e.target.value })} className="input-field" dir="ltr" />
                </div>
              </div>
              <hr />
              <h4 className="font-medium text-gray-700">بيانات ولي الأمر</h4>
              <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                  <label className="block text-sm font-medium text-gray-700 mb-1">اسم ولي الأمر</label>
                  <input type="text" value={formData.guardianName} onChange={(e) => setFormData({ ...formData, guardianName: e.target.value })} className="input-field" />
                </div>
                <div>
                  <label className="block text-sm font-medium text-gray-700 mb-1">هاتف ولي الأمر</label>
                  <input type="tel" value={formData.guardianPhone} onChange={(e) => setFormData({ ...formData, guardianPhone: e.target.value })} className="input-field" dir="ltr" />
                </div>
              </div>
              <div>
                <label className="block text-sm font-medium text-gray-700 mb-1">العنوان</label>
                <input type="text" value={formData.address} onChange={(e) => setFormData({ ...formData, address: e.target.value })} className="input-field" />
              </div>
              <div className="flex gap-3 pt-4">
                <button type="submit" className="btn-primary flex-1">{editingStudent ? 'تحديث' : 'إضافة'}</button>
                <button type="button" onClick={() => setShowForm(false)} className="btn-secondary">إلغاء</button>
              </div>
            </form>
          </div>
        </div>
      )}
    </div>
  );
}
