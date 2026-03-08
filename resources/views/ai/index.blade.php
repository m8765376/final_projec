@extends('layouts.app')
@section('title', 'الذكاء الاصطناعي')

@section('content')
<h4 class="mb-4"><i class="fas fa-robot"></i> نظام الذكاء الاصطناعي</h4>

<div class="row g-4">
    <!-- Analyze Student -->
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header bg-primary text-white"><h6 class="mb-0"><i class="fas fa-chart-pie"></i> تحليل أداء طالب</h6></div>
            <div class="card-body">
                <p class="text-muted">تحليل شامل لأداء الطالب الأكاديمي مع توصيات وتقييم نقاط القوة والضعف.</p>
                <form method="POST" action="{{ route('ai.analyze-student') }}">
                    @csrf
                    <div class="mb-3"><label class="form-label">رقم الطالب (ID)</label><input type="number" name="student_id" class="form-control" placeholder="أدخل رقم الطالب" required></div>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> تحليل</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Study Plan -->
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header bg-success text-white"><h6 class="mb-0"><i class="fas fa-book-reader"></i> خطة دراسية مخصصة</h6></div>
            <div class="card-body">
                <p class="text-muted">إنشاء خطة دراسية ذكية حسب أداء الطالب ونقاط الضعف.</p>
                <form method="POST" action="{{ route('ai.study-plan') }}">
                    @csrf
                    <div class="mb-3"><label class="form-label">رقم الطالب (ID)</label><input type="number" name="student_id" class="form-control" required></div>
                    <button type="submit" class="btn btn-success"><i class="fas fa-magic"></i> إنشاء خطة</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Summarize Lesson -->
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header bg-info text-white"><h6 class="mb-0"><i class="fas fa-file-alt"></i> تلخيص درس</h6></div>
            <div class="card-body">
                <p class="text-muted">تلخيص محتوى الدرس تلقائياً مع استخراج النقاط الرئيسية.</p>
                <form method="POST" action="{{ route('ai.summarize') }}">
                    @csrf
                    <div class="mb-3"><textarea name="content" class="form-control" rows="5" placeholder="الصق محتوى الدرس هنا (50 حرف على الأقل)..." required minlength="50"></textarea></div>
                    <button type="submit" class="btn btn-info text-white"><i class="fas fa-compress-alt"></i> تلخيص</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Weak Students -->
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header bg-danger text-white"><h6 class="mb-0"><i class="fas fa-exclamation-triangle"></i> كشف الطلاب الضعاف</h6></div>
            <div class="card-body">
                <p class="text-muted">اكتشاف الطلاب ذوي الأداء المنخفض وإرسال تنبيهات تلقائية.</p>
                <a href="{{ route('ai.weak-students') }}" class="btn btn-danger"><i class="fas fa-search"></i> كشف وتنبيه</a>
            </div>
        </div>
    </div>
</div>
@endsection
