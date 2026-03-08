<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Models\SchoolClass;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AssignmentController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $schoolId = $this->getSchoolId();

        $query = Assignment::where('school_id', $schoolId)->with(['class_', 'subject', 'teacher']);

        if ($user->isTeacher()) {
            $query->where('teacher_id', $user->id);
        } elseif ($user->isStudent() && $user->student) {
            $query->where('class_id', $user->student->class_id)->where('status', 'published');
        }

        if ($request->filled('class_id')) $query->where('class_id', $request->class_id);
        if ($request->filled('subject_id')) $query->where('subject_id', $request->subject_id);

        $assignments = $query->latest()->paginate(20);
        $classes = SchoolClass::where('school_id', $schoolId)->where('is_active', true)->get();
        $subjects = Subject::where('school_id', $schoolId)->where('is_active', true)->get();

        return view('assignments.index', compact('assignments', 'classes', 'subjects'));
    }

    public function create()
    {
        $schoolId = $this->getSchoolId();
        $classes = SchoolClass::where('school_id', $schoolId)->where('is_active', true)->get();
        $subjects = Subject::where('school_id', $schoolId)->where('is_active', true)->get();
        return view('assignments.create', compact('classes', 'subjects'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'class_id' => 'required|exists:classes,id',
            'subject_id' => 'required|exists:subjects,id',
            'max_score' => 'required|numeric|min:1',
            'due_date' => 'required|date|after:now',
            'file' => 'nullable|file|max:10240',
            'status' => 'required|in:draft,published',
        ]);

        $data = $request->only(['title', 'description', 'class_id', 'subject_id', 'max_score', 'due_date', 'status']);
        $data['school_id'] = $this->getSchoolId();
        $data['teacher_id'] = Auth::id();

        if ($request->hasFile('file')) {
            $data['file_path'] = $request->file('file')->store('assignments', 'public');
        }

        Assignment::create($data);

        return redirect()->route('assignments.index')->with('success', 'تم إنشاء الواجب بنجاح');
    }

    public function show(Assignment $assignment)
    {
        $assignment->load(['class_', 'subject', 'teacher', 'submissions.student.user']);
        $userSubmission = null;

        if (Auth::user()->isStudent() && Auth::user()->student) {
            $userSubmission = $assignment->submissions()->where('student_id', Auth::user()->student->id)->first();
        }

        return view('assignments.show', compact('assignment', 'userSubmission'));
    }

    public function submit(Request $request, Assignment $assignment)
    {
        $request->validate([
            'content' => 'nullable|string',
            'file' => 'nullable|file|max:10240',
        ]);

        $student = Auth::user()->student;
        if (!$student) abort(403);

        $data = [
            'assignment_id' => $assignment->id,
            'student_id' => $student->id,
            'content' => $request->content,
            'status' => now()->isAfter($assignment->due_date) ? 'late' : 'submitted',
            'submitted_at' => now(),
        ];

        if ($request->hasFile('file')) {
            $data['file_path'] = $request->file('file')->store('submissions', 'public');
        }

        AssignmentSubmission::updateOrCreate(
            ['assignment_id' => $assignment->id, 'student_id' => $student->id],
            $data
        );

        return redirect()->route('assignments.show', $assignment)->with('success', 'تم تسليم الواجب بنجاح');
    }

    public function gradeSubmission(Request $request, AssignmentSubmission $submission)
    {
        $request->validate([
            'score' => 'required|numeric|min:0',
            'feedback' => 'nullable|string',
        ]);

        $submission->update([
            'score' => $request->score,
            'feedback' => $request->feedback,
            'status' => 'graded',
            'graded_at' => now(),
        ]);

        return back()->with('success', 'تم تقييم الواجب بنجاح');
    }

    public function edit(Assignment $assignment)
    {
        $schoolId = $this->getSchoolId();
        $classes = SchoolClass::where('school_id', $schoolId)->where('is_active', true)->get();
        $subjects = Subject::where('school_id', $schoolId)->where('is_active', true)->get();
        return view('assignments.edit', compact('assignment', 'classes', 'subjects'));
    }

    public function update(Request $request, Assignment $assignment)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'class_id' => 'required|exists:classes,id',
            'subject_id' => 'required|exists:subjects,id',
            'max_score' => 'required|numeric|min:1',
            'due_date' => 'required|date',
            'status' => 'required|in:draft,published,closed',
        ]);

        $assignment->update($request->only(['title', 'description', 'class_id', 'subject_id', 'max_score', 'due_date', 'status']));

        return redirect()->route('assignments.show', $assignment)->with('success', 'تم تحديث الواجب بنجاح');
    }

    public function destroy(Assignment $assignment)
    {
        $assignment->delete();
        return redirect()->route('assignments.index')->with('success', 'تم حذف الواجب بنجاح');
    }
}
