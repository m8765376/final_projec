@extends('layouts.app')
@section('title', 'أسئلة الامتحان')

@section('content')
<h4 class="mb-4">أسئلة: {{ $exam->title }}</h4>

<div class="row g-4">
    <div class="col-md-5">
        <div class="card">
            <div class="card-header"><h6 class="mb-0"><i class="fas fa-plus"></i> إضافة سؤال</h6></div>
            <div class="card-body">
                <form method="POST" action="{{ route('exams.store-question', $exam) }}">
                    @csrf
                    <div class="mb-3"><label class="form-label">نوع السؤال</label><select name="type" class="form-select" id="qtype" onchange="toggleOptions()"><option value="multiple_choice">اختيار متعدد</option><option value="true_false">صح/خطأ</option><option value="short_answer">إجابة قصيرة</option><option value="essay">مقالي</option><option value="fill_blank">ملء الفراغ</option></select></div>
                    <div class="mb-3"><label class="form-label">السؤال</label><textarea name="question" class="form-control" rows="3" required></textarea></div>
                    <div class="mb-3" id="optionsDiv">
                        <label class="form-label">الخيارات (سطر لكل خيار)</label>
                        <textarea name="options_text" class="form-control" rows="4" id="optionsText" placeholder="الخيار أ&#10;الخيار ب&#10;الخيار ج&#10;الخيار د"></textarea>
                    </div>
                    <div class="mb-3"><label class="form-label">الإجابة الصحيحة</label><input type="text" name="correct_answer" class="form-control"></div>
                    <div class="mb-3"><label class="form-label">الدرجة</label><input type="number" name="marks" class="form-control" value="1" step="0.5" required></div>
                    <div class="mb-3"><label class="form-label">التفسير</label><textarea name="explanation" class="form-control" rows="2"></textarea></div>
                    <button type="submit" class="btn btn-primary w-100"><i class="fas fa-plus"></i> إضافة السؤال</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-7">
        <div class="card">
            <div class="card-header"><h6 class="mb-0">الأسئلة الحالية ({{ $exam->questions->count() }})</h6></div>
            <div class="card-body">
                @forelse($exam->questions as $q)
                <div class="border rounded p-3 mb-3">
                    <div class="d-flex justify-content-between"><strong>س{{ $loop->iteration }}: {{ $q->question }}</strong><span class="badge bg-primary">{{ $q->marks }} د</span></div>
                    @if($q->options)<ul class="mt-2 mb-0">@foreach($q->options as $o)<li>{{ $o }}</li>@endforeach</ul>@endif
                    @if($q->correct_answer)<p class="mt-1 mb-0 text-success small"><i class="fas fa-check"></i> {{ $q->correct_answer }}</p>@endif
                </div>
                @empty
                <p class="text-center text-muted">لا توجد أسئلة بعد</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function toggleOptions() {
    const t = document.getElementById('qtype').value;
    document.getElementById('optionsDiv').style.display = (t === 'multiple_choice' || t === 'true_false') ? 'block' : 'none';
    if (t === 'true_false') document.getElementById('optionsText').value = 'صح\nخطأ';
}
// Convert options text to array before submit
document.querySelector('form').addEventListener('submit', function(e) {
    const text = document.getElementById('optionsText').value;
    if (text.trim()) {
        const opts = text.split('\n').filter(o => o.trim());
        const hidden = document.createElement('input');
        opts.forEach((o, i) => {
            const h = document.createElement('input');
            h.type = 'hidden'; h.name = 'options[' + i + ']'; h.value = o.trim();
            this.appendChild(h);
        });
    }
});
</script>
@endpush
