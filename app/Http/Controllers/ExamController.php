<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\Question;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Services\ExamService;
use Illuminate\Http\Request;

class ExamController extends Controller
{
    public function __construct(private ExamService $examService) {}

    public function index(Request $request)
    {
        $user = $request->user();
        $schoolId = $user->school_id;

        $query = Exam::where('school_id', $schoolId)
            ->with(['class', 'subject', 'teacher.user']);

        if ($user->hasRole('teacher') && $user->teacher) {
            $query->where('teacher_id', $user->teacher->id);
        }

        if ($user->hasRole('student') && $user->student) {
            $query->where('class_id', $user->student->class_id)
                ->whereIn('status', ['published', 'active']);
        }

        $exams = $query->latest()->paginate(15);

        return view('exams.index', compact('exams'));
    }

    public function create()
    {
        $user = auth()->user();
        $classes = SchoolClass::where('school_id', $user->school_id)->where('status', 'active')->get();
        $subjects = Subject::where('school_id', $user->school_id)->where('status', 'active')->get();

        return view('exams.create', compact('classes', 'subjects'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'class_id' => 'required|exists:classes,id',
            'subject_id' => 'required|exists:subjects,id',
            'duration_minutes' => 'required|integer|min:5',
            'total_marks' => 'required|numeric|min:1',
            'passing_marks' => 'required|numeric|min:0',
            'start_time' => 'nullable|date',
            'end_time' => 'nullable|date|after:start_time',
            'shuffle_questions' => 'boolean',
            'show_result' => 'boolean',
            'max_attempts' => 'integer|min:1',
        ]);

        $data['school_id'] = $request->user()->school_id;
        $data['teacher_id'] = $request->user()->teacher->id;

        $exam = $this->examService->createExam($data);

        return redirect()->route('exams.questions', $exam)
            ->with('success', 'Exam created. Now add questions.');
    }

    public function show(Exam $exam)
    {
        $exam->load(['class', 'subject', 'teacher.user', 'questions', 'results.student.user']);
        return view('exams.show', compact('exam'));
    }

    public function questions(Exam $exam)
    {
        $exam->load('questions');
        return view('exams.questions', compact('exam'));
    }

    public function storeQuestion(Request $request, Exam $exam)
    {
        $data = $request->validate([
            'type' => 'required|in:multiple_choice,true_false,short_answer,essay',
            'question' => 'required|string',
            'options' => 'nullable|array',
            'correct_answer' => 'nullable|string',
            'marks' => 'required|numeric|min:0.5',
            'explanation' => 'nullable|string',
        ]);

        $this->examService->addQuestion($exam, $data);

        return back()->with('success', 'Question added successfully.');
    }

    public function take(Exam $exam)
    {
        $student = auth()->user()->student;
        $result = $this->examService->startExam($exam, $student->id);
        $questions = $exam->shuffle_questions
            ? $exam->questions->shuffle()
            : $exam->questions->sortBy('order');

        return view('exams.take', compact('exam', 'questions', 'result'));
    }

    public function submitExam(Request $request, Exam $exam)
    {
        $request->validate([
            'result_id' => 'required|exists:exam_results,id',
            'answers' => 'required|array',
        ]);

        $result = \App\Models\ExamResult::findOrFail($request->result_id);

        foreach ($request->answers as $questionId => $answer) {
            $this->examService->submitAnswer($result, $questionId, $answer);
        }

        $result = $this->examService->finishExam($result);
        $this->examService->autoGrade($result);

        return redirect()->route('exams.result', [$exam, $result])
            ->with('success', 'Exam submitted successfully.');
    }

    public function result(Exam $exam, \App\Models\ExamResult $result)
    {
        $result->load(['answers.question', 'student.user']);
        return view('exams.result', compact('exam', 'result'));
    }

    public function destroy(Exam $exam)
    {
        $exam->delete();
        return redirect()->route('exams.index')
            ->with('success', 'Exam deleted successfully.');
    }
}
