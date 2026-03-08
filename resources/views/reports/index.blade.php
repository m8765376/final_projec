@extends('layouts.app')
@section('title', 'التقارير')

@section('content')
<h4 class="mb-4"><i class="fas fa-chart-bar"></i> التقارير</h4>

<div class="row g-4">
    <div class="col-md-3">
        <a href="{{ route('reports.attendance') }}" class="text-decoration-none">
            <div class="stat-card text-center">
                <div class="stat-icon bg-success bg-opacity-10 text-success mx-auto mb-3"><i class="fas fa-clipboard-check fa-2x"></i></div>
                <h5>تقرير الحضور</h5>
                <p class="text-muted small">إحصائيات الحضور والغياب حسب الفصل والشهر</p>
            </div>
        </a>
    </div>
    <div class="col-md-3">
        <a href="{{ route('reports.grades') }}" class="text-decoration-none">
            <div class="stat-card text-center">
                <div class="stat-icon bg-primary bg-opacity-10 text-primary mx-auto mb-3"><i class="fas fa-chart-line fa-2x"></i></div>
                <h5>تقرير الدرجات</h5>
                <p class="text-muted small">توزيع الدرجات والتقديرات حسب الفصل</p>
            </div>
        </a>
    </div>
    <div class="col-md-3">
        <a href="{{ route('reports.financial') }}" class="text-decoration-none">
            <div class="stat-card text-center">
                <div class="stat-icon bg-warning bg-opacity-10 text-warning mx-auto mb-3"><i class="fas fa-money-bill-wave fa-2x"></i></div>
                <h5>التقرير المالي</h5>
                <p class="text-muted small">الإيرادات والمدفوعات والمتأخرات</p>
            </div>
        </a>
    </div>
    <div class="col-md-3">
        <a href="{{ route('reports.students') }}" class="text-decoration-none">
            <div class="stat-card text-center">
                <div class="stat-icon bg-danger bg-opacity-10 text-danger mx-auto mb-3"><i class="fas fa-users fa-2x"></i></div>
                <h5>تقرير الطلاب</h5>
                <p class="text-muted small">إحصائيات عامة عن الطلاب</p>
            </div>
        </a>
    </div>
</div>
@endsection
