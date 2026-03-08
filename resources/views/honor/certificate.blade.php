<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>شهادة تفوق - {{ $honor->student->user->name }}</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700;800&display=swap');
        * { font-family: 'Tajawal', sans-serif; margin: 0; padding: 0; }
        body { display: flex; justify-content: center; align-items: center; min-height: 100vh; background: #f0f0f0; }
        .certificate {
            width: 800px; height: 566px; background: white; position: relative; overflow: hidden;
            border: 3px solid #1e1b4b; box-shadow: 0 10px 40px rgba(0,0,0,0.1);
        }
        .certificate::before {
            content: ''; position: absolute; top: 0; left: 0; right: 0; bottom: 0;
            border: 15px solid transparent; border-image: linear-gradient(135deg, #ffd700, #1e1b4b, #ffd700) 1;
        }
        .inner { padding: 50px; text-align: center; height: 100%; display: flex; flex-direction: column; justify-content: center; }
        .header { color: #1e1b4b; margin-bottom: 10px; }
        .header h1 { font-size: 2.5rem; font-weight: 800; }
        .header h3 { font-size: 1.2rem; color: #4f46e5; font-weight: 400; }
        .school-name { font-size: 1.3rem; color: #7c3aed; margin: 10px 0; }
        .body-text { font-size: 1.1rem; color: #333; margin: 15px 0; line-height: 1.8; }
        .student-name { font-size: 2rem; font-weight: 800; color: #1e1b4b; margin: 10px 0; }
        .rank { font-size: 1.5rem; color: #ffd700; font-weight: 700; }
        .details { display: flex; justify-content: center; gap: 30px; margin: 15px 0; font-size: 0.95rem; color: #555; }
        .footer { display: flex; justify-content: space-between; margin-top: 20px; font-size: 0.85rem; color: #777; }
        .trophy { font-size: 3rem; color: #ffd700; margin-bottom: 5px; }
        @media print { body { background: white; } .no-print { display: none; } }
    </style>
</head>
<body>
    <div>
        <div class="certificate">
            <div class="inner">
                <div class="trophy">&#127942;</div>
                <div class="header">
                    <h1>شهادة تفوق</h1>
                    <h3>Certificate of Excellence</h3>
                </div>
                <div class="school-name">{{ $school->name }}</div>
                <div class="body-text">تشهد إدارة المدرسة بأن الطالب/ة</div>
                <div class="student-name">{{ $honor->student->user->name }}</div>
                <div class="rank">المركز {{ $honor->rank }} على مستوى الفصل</div>
                <div class="details">
                    <span>الفصل: {{ $honor->class_->name }}</span>
                    <span>المعدل: {{ $honor->average_score }}%</span>
                    <span>GPA: {{ $honor->gpa }}</span>
                    <span>الفترة: {{ ['first'=>'الأولى','second'=>'الثانية','final'=>'النهائية'][$honor->term] ?? $honor->term }}</span>
                </div>
                <div class="footer">
                    <span>رقم الشهادة: {{ $certificate->certificate_number }}</span>
                    <span>تاريخ الإصدار: {{ $certificate->issue_date->format('Y/m/d') }}</span>
                    <span>{{ $honor->academicYear->name ?? '' }}</span>
                </div>
            </div>
        </div>
        <div class="no-print" style="text-align:center;margin-top:20px">
            <button onclick="window.print()" style="padding:10px 30px;font-size:1.1rem;background:#4f46e5;color:white;border:none;border-radius:8px;cursor:pointer">
                <i class="fas fa-print"></i> طباعة الشهادة
            </button>
            <a href="{{ route('honor.index') }}" style="padding:10px 30px;font-size:1.1rem;background:#e2e8f0;color:#333;border:none;border-radius:8px;text-decoration:none;margin-right:10px">رجوع</a>
        </div>
    </div>
</body>
</html>
