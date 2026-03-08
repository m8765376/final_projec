import React, { useState, useEffect } from 'react';
import { gradesAPI, studentsAPI, subjectsAPI } from '../api/client';
import { Plus, X, ClipboardList } from 'lucide-react';

export default function Grades() {
  const [grades, setGrades] = useState([]);
  const [students, setStudents] = useState([]);
  const [subjects, setSubjects] = useState([]);
  const [loading, setLoading] = useState(true);
  const [showForm, setShowForm] = useState(false);
  const [formData, setFormData] = useState({
    studentId: '', subjectId: '', score: '', maxScore: '100', examType: 'MIDTERM', semester: 'First',
  });

  useEffect(() => { loadData(); }, []);

  const loadData = async () => {
    try {
      const [gRes, sRes, subRes] = await Promise.all([
        gradesAPI.list(), studentsAPI.list(), subjectsAPI.list(),
      ]);
      setGrades(gRes.data.data);
      setStudents(sRes.data.data);
      setSubjects(subRes.data.data);
    } catch (error) { console.error(error); } finally { setLoading(false); }
  };

  const handleSubmit = async (e) => {
    e.preventDefault();
    try {
      await gradesAPI.create(formData);
      setShowForm(false);
      loadData();
    } catch (error) { alert(error.response?.data?.message || 'حدث خطأ'); }
  };

  const handleDelete = async (id) => {
    if (!confirm('هل أنت متأكد؟')) return;
    try { await gradesAPI.delete(id); loadData(); } catch { alert('حدث خطأ'); }
  };

  const getScoreColor = (score, max) => {
    const pct = (score / max) * 100;
    if (pct >= 90) return 'text-green-600 bg-green-50';
    if (pct >= 70) return 'text-blue-600 bg-blue-50';
    if (pct >= 50) return 'text-yellow-600 bg-yellow-50';
    return 'text-red-600 bg-red-50';
  };

  const examTypeLabels = { MIDTERM: 'اختبار نصفي', FINAL: 'اختبار نهائي', QUIZ: 'اختبار قصير', HOMEWORK: 'واجب', PROJECT: 'مشروع' };

  if (loading) return <div className="flex items-center justify-center h-64"><div className="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600" /></div>;

  return (
    <div className="space-y-6">
      <div className="flex items-center justify-between">
        <h2 className="text-2xl font-bold text-gray-800">إدارة الدرجات</h2>
        <button onClick={() => { setFormData({ studentId: '', subjectId: '', score: '', maxScore: '100', examType: 'MIDTERM', semester: 'First' }); setShowForm(true); }} className="btn-primary flex items-center gap-2">
          <Plus size={20} /> إضافة درجة
        </button>
      </div>

      <div className="card overflow-x-auto">
        <table className="w-full text-sm">
          <thead>
            <tr className="text-right border-b border-gray-200">
              <th className="pb-3 font-medium text-gray-500">الطالب</th>
              <th className="pb-3 font-medium text-gray-500">المادة</th>
              <th className="pb-3 font-medium text-gray-500">نوع الاختبار</th>
              <th className="pb-3 font-medium text-gray-500">الدرجة</th>
              <th className="pb-3 font-medium text-gray-500">التاريخ</th>
              <th className="pb-3 font-medium text-gray-500">إجراءات</th>
            </tr>
          </thead>
          <tbody>
            {grades.map((g) => (
              <tr key={g.id} className="border-b border-gray-50 hover:bg-gray-50">
                <td className="py-3 font-medium text-gray-800">{g.student?.name}</td>
                <td className="py-3 text-gray-600">{g.subject?.name}</td>
                <td className="py-3 text-gray-600">{examTypeLabels[g.examType] || g.examType}</td>
                <td className="py-3">
                  <span className={`px-2 py-1 rounded-lg font-bold text-sm ${getScoreColor(g.score, g.maxScore)}`}>
                    {g.score} / {g.maxScore}
                  </span>
                </td>
                <td className="py-3 text-gray-500 text-xs">{new Date(g.date).toLocaleDateString('ar-SA')}</td>
                <td className="py-3">
                  <button onClick={() => handleDelete(g.id)} className="p-1.5 text-red-600 hover:bg-red-50 rounded text-xs">حذف</button>
                </td>
              </tr>
            ))}
          </tbody>
        </table>
        {grades.length === 0 && <div className="text-center py-12"><ClipboardList size={48} className="mx-auto text-gray-300 mb-4" /><p className="text-gray-500">لا توجد درجات</p></div>}
      </div>

      {showForm && (
        <div className="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
          <div className="bg-white rounded-2xl w-full max-w-lg">
            <div className="flex items-center justify-between p-6 border-b">
              <h3 className="text-lg font-bold">إضافة درجة</h3>
              <button onClick={() => setShowForm(false)} className="text-gray-400 hover:text-gray-600"><X size={24} /></button>
            </div>
            <form onSubmit={handleSubmit} className="p-6 space-y-4">
              <div><label className="block text-sm font-medium text-gray-700 mb-1">الطالب *</label><select value={formData.studentId} onChange={(e) => setFormData({ ...formData, studentId: e.target.value })} className="input-field" required><option value="">اختر الطالب</option>{students.map((s) => <option key={s.id} value={s.id}>{s.name} ({s.studentNumber})</option>)}</select></div>
              <div><label className="block text-sm font-medium text-gray-700 mb-1">المادة *</label><select value={formData.subjectId} onChange={(e) => setFormData({ ...formData, subjectId: e.target.value })} className="input-field" required><option value="">اختر المادة</option>{subjects.map((s) => <option key={s.id} value={s.id}>{s.name}</option>)}</select></div>
              <div className="grid grid-cols-2 gap-4">
                <div><label className="block text-sm font-medium text-gray-700 mb-1">الدرجة *</label><input type="number" value={formData.score} onChange={(e) => setFormData({ ...formData, score: e.target.value })} className="input-field" required min="0" dir="ltr" /></div>
                <div><label className="block text-sm font-medium text-gray-700 mb-1">الدرجة القصوى</label><input type="number" value={formData.maxScore} onChange={(e) => setFormData({ ...formData, maxScore: e.target.value })} className="input-field" min="1" dir="ltr" /></div>
              </div>
              <div className="grid grid-cols-2 gap-4">
                <div><label className="block text-sm font-medium text-gray-700 mb-1">نوع الاختبار *</label><select value={formData.examType} onChange={(e) => setFormData({ ...formData, examType: e.target.value })} className="input-field"><option value="MIDTERM">اختبار نصفي</option><option value="FINAL">اختبار نهائي</option><option value="QUIZ">اختبار قصير</option><option value="HOMEWORK">واجب</option><option value="PROJECT">مشروع</option></select></div>
                <div><label className="block text-sm font-medium text-gray-700 mb-1">الفصل الدراسي</label><select value={formData.semester} onChange={(e) => setFormData({ ...formData, semester: e.target.value })} className="input-field"><option value="First">الأول</option><option value="Second">الثاني</option><option value="Third">الثالث</option></select></div>
              </div>
              <div className="flex gap-3 pt-4">
                <button type="submit" className="btn-primary flex-1">إضافة</button>
                <button type="button" onClick={() => setShowForm(false)} className="btn-secondary">إلغاء</button>
              </div>
            </form>
          </div>
        </div>
      )}
    </div>
  );
}
