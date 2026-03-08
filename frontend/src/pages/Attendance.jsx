import React, { useState, useEffect } from 'react';
import { attendanceAPI, classesAPI, studentsAPI } from '../api/client';
import { CalendarCheck, Save } from 'lucide-react';

export default function Attendance() {
  const [classes, setClasses] = useState([]);
  const [students, setStudents] = useState([]);
  const [selectedClass, setSelectedClass] = useState('');
  const [selectedDate, setSelectedDate] = useState(new Date().toISOString().split('T')[0]);
  const [attendanceData, setAttendanceData] = useState({});
  const [loading, setLoading] = useState(true);
  const [saving, setSaving] = useState(false);

  useEffect(() => { loadClasses(); }, []);

  useEffect(() => {
    if (selectedClass) loadStudents();
  }, [selectedClass]);

  const loadClasses = async () => {
    try {
      const res = await classesAPI.list();
      setClasses(res.data.data);
    } catch (error) { console.error(error); } finally { setLoading(false); }
  };

  const loadStudents = async () => {
    try {
      const res = await studentsAPI.list({ classId: selectedClass });
      setStudents(res.data.data);
      // Initialize attendance data
      const initial = {};
      res.data.data.forEach((s) => { initial[s.id] = 'PRESENT'; });
      setAttendanceData(initial);
    } catch (error) { console.error(error); }
  };

  const handleSave = async () => {
    setSaving(true);
    try {
      const records = Object.entries(attendanceData).map(([studentId, status]) => ({
        studentId, status,
      }));
      await attendanceAPI.bulkRecord({ records, date: selectedDate });
      alert('تم حفظ الحضور بنجاح');
    } catch (error) {
      alert('حدث خطأ في حفظ الحضور');
    } finally {
      setSaving(false);
    }
  };

  const statusColors = {
    PRESENT: 'bg-green-100 text-green-700 border-green-300',
    ABSENT: 'bg-red-100 text-red-700 border-red-300',
    LATE: 'bg-yellow-100 text-yellow-700 border-yellow-300',
    EXCUSED: 'bg-blue-100 text-blue-700 border-blue-300',
  };

  const statusLabels = { PRESENT: 'حاضر', ABSENT: 'غائب', LATE: 'متأخر', EXCUSED: 'مستأذن' };

  if (loading) return <div className="flex items-center justify-center h-64"><div className="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600" /></div>;

  return (
    <div className="space-y-6">
      <h2 className="text-2xl font-bold text-gray-800">تسجيل الحضور والغياب</h2>

      <div className="card flex flex-wrap gap-4 items-end">
        <div className="flex-1 min-w-[200px]">
          <label className="block text-sm font-medium text-gray-700 mb-1">الفصل</label>
          <select value={selectedClass} onChange={(e) => setSelectedClass(e.target.value)} className="input-field">
            <option value="">اختر الفصل</option>
            {classes.map((c) => <option key={c.id} value={c.id}>{c.name} ({c._count?.students || 0} طالب)</option>)}
          </select>
        </div>
        <div>
          <label className="block text-sm font-medium text-gray-700 mb-1">التاريخ</label>
          <input type="date" value={selectedDate} onChange={(e) => setSelectedDate(e.target.value)} className="input-field" dir="ltr" />
        </div>
        {selectedClass && students.length > 0 && (
          <button onClick={handleSave} disabled={saving} className="btn-success flex items-center gap-2">
            <Save size={18} />
            {saving ? 'جاري الحفظ...' : 'حفظ الحضور'}
          </button>
        )}
      </div>

      {selectedClass && students.length > 0 && (
        <div className="card">
          <div className="flex items-center justify-between mb-4">
            <h3 className="font-bold text-gray-800">قائمة الطلاب ({students.length})</h3>
            <div className="flex gap-2">
              <button onClick={() => { const d = {}; students.forEach((s) => { d[s.id] = 'PRESENT'; }); setAttendanceData(d); }} className="text-xs btn-success">الكل حاضر</button>
              <button onClick={() => { const d = {}; students.forEach((s) => { d[s.id] = 'ABSENT'; }); setAttendanceData(d); }} className="text-xs btn-danger">الكل غائب</button>
            </div>
          </div>
          <div className="space-y-3">
            {students.map((student, idx) => (
              <div key={student.id} className="flex items-center justify-between py-3 px-4 bg-gray-50 rounded-lg">
                <div className="flex items-center gap-3">
                  <span className="text-sm text-gray-400 w-6">{idx + 1}</span>
                  <div className="w-9 h-9 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 font-bold text-sm">
                    {student.name.charAt(0)}
                  </div>
                  <div>
                    <p className="font-medium text-gray-800">{student.name}</p>
                    <p className="text-xs text-gray-500">{student.studentNumber}</p>
                  </div>
                </div>
                <div className="flex gap-2">
                  {['PRESENT', 'ABSENT', 'LATE', 'EXCUSED'].map((status) => (
                    <button
                      key={status}
                      onClick={() => setAttendanceData({ ...attendanceData, [student.id]: status })}
                      className={`px-3 py-1.5 rounded-lg text-xs font-medium border transition-all ${
                        attendanceData[student.id] === status
                          ? statusColors[status] + ' ring-2 ring-offset-1'
                          : 'bg-white text-gray-400 border-gray-200 hover:bg-gray-100'
                      }`}
                      style={attendanceData[student.id] === status ? { ringColor: status === 'PRESENT' ? '#22c55e' : status === 'ABSENT' ? '#ef4444' : status === 'LATE' ? '#eab308' : '#3b82f6' } : {}}
                    >
                      {statusLabels[status]}
                    </button>
                  ))}
                </div>
              </div>
            ))}
          </div>
        </div>
      )}

      {selectedClass && students.length === 0 && (
        <div className="text-center py-12">
          <CalendarCheck size={48} className="mx-auto text-gray-300 mb-4" />
          <p className="text-gray-500">لا يوجد طلاب في هذا الفصل</p>
        </div>
      )}

      {!selectedClass && (
        <div className="text-center py-12">
          <CalendarCheck size={48} className="mx-auto text-gray-300 mb-4" />
          <p className="text-gray-500">اختر فصلا لتسجيل الحضور</p>
        </div>
      )}
    </div>
  );
}
