<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Models\SchoolClass;
use App\Models\Subject;
use Illuminate\Http\Request;

class AssignmentController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $schoolId = $user->school_id;

        $query = Assignment::where('school_id', $schoolId)
            ->with(['class', 'subject', 'teacher.user']);

        if ($user->hasRole('teacher') && $user->teacher) {
            $query->where('teacher_id', $user->teacher->id);
        }

        if ($user->hasRole('student') && $user->student) {
            $query->where('class_id', $user->student->class_id)
                ->where('status', 'published');
        }

        $assignments = $query->latest()->paginate(15);

        return view('assignments.index', compact('assignments'));
    }

    public function create()
    {
        $user = auth()->user();
        $classes = SchoolClass::where('school_id', $user->school_id)->where('status', 'active')->get();
        $subjects = Subject::where('school_id', $user->school_id)->where('status', 'active')->get();

        return view('assignments.create', compact('classes', 'subjects'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'class_id' => 'required|exists:classes,id',
            'subject_id' => 'required|exists:subjects,id',
            'max_score' => 'nullable|numeric|min:0',
            'due_date' => 'required|date|after:today',
            'status' => 'nullable|in:draft,published',
            'file' => 'nullable|file|max:10240',
        ]);

        $data['school_id'] = $request->user()->school_id;
        $data['teacher_id'] = $request->user()->teacher->id;

        if ($request->hasFile('file')) {
            $data['file_path'] = $request->file('file')->store('assignments', 'public');
        }

        Assignment::create($data);

        return redirect()->route('assignments.index')
            ->with('success', 'Assignment created successfully.');
    }

    public function show(Assignment $assignment)
    {
        $assignment->load(['class', 'subject', 'teacher.user', 'submissions.student.user']);
        return view('assignments.show', compact('assignment'));
    }

    public function submit(Request $request, Assignment $assignment)
    {
        $request->validate([
            'content' => 'nullable|string',
            'file' => 'nullable|file|max:10240',
        ]);

        $student = $request->user()->student;
        $data = [
            'assignment_id' => $assignment->id,
            'student_id' => $student->id,
            'content' => $request->content,
            'submitted_at' => now(),
            'status' => 'submitted',
        ];

        if ($request->hasFile('file')) {
            $data['file_path'] = $request->file('file')->store('submissions', 'public');
        }

        AssignmentSubmission::updateOrCreate(
            ['assignment_id' => $assignment->id, 'student_id' => $student->id],
            $data
        );

        return redirect()->route('assignments.show', $assignment)
            ->with('success', 'Assignment submitted successfully.');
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

        return back()->with('success', 'Submission graded successfully.');
    }

    public function destroy(Assignment $assignment)
    {
        $assignment->delete();
        return redirect()->route('assignments.index')
            ->with('success', 'Assignment deleted successfully.');
    }
}
