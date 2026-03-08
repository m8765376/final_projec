<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\ExamQuestion;
use App\Models\ExamAttempt;
use App\Models\ExamAnswer;
use App\Models\SchoolClass;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ExamController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $schoolId = $this->getSchoolId();

        $query = Exam::where('school_id', $schoolId)->with(['class_', 'subject', 'teacher']);

        if ($user->isTeacher()) {
            $query->where('teacher_id', $user->id);
        } elseif ($user->isStudent() && $user->student) {
            $query->where('class_id', $user->student->class_id)->where('is_published', true);
        }

        $exams = $query->latest()->paginate(20);
        $classes = SchoolClass::where('school_id', $schoolId)->where('is_active', true)->get();
        $subjects = Subject::where('school_id', $schoolId)->where('is_active', true)->get();

        return view('exams.index', compact('exams', 'classes', 'subjects'));
    }

    public function create()
    {
        $schoolId = $this->getSchoolId();
        $classes = SchoolClass::where('school_id', $schoolId)->where('is_active', true)->get();
        $subjects = Subject::where('school_id', $schoolId)->where('is_active', true)->get();
        return view('exams.create', compact('classes', 'subjects'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'class_id' => 'required|exists:classes,id',
            'subject_id' => 'required|exists:subjects,id',
            'type' => 'required|in:quiz,midterm,final,practice',
            'total_marks' => 'required|numeric|min:1',
            'passing_marks' => 'required|numeric|min:0',
            'duration_minutes' => 'required|integer|min:5',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time',
        ]);

        $exam = Exam::create(array_merge(
            $request->only(['title', 'description', 'class_id', 'subject_id', 'type', 'total_marks', 'passing_marks', 'duration_minutes', 'start_time', 'end_time', 'shuffle_questions', 'max_attempts']),
            ['school_id' => $this->getSchoolId(), 'teacher_id' => Auth::id()]
        ));

        return redirect()->route('exams.questions', $exam)->with('success', 'تم إنشاء الامتحان، أضف الأسئلة الآن');
    }

    public function show(Exam $exam)
    {
        $exam->load(['class_', 'subject', 'teacher', 'questions', 'attempts.student.user']);
        return view('exams.show', compact('exam'));
    }

    public function questions(Exam $exam)
    {
        $exam->load('questions');
        return view('exams.questions', compact('exam'));
    }

    public function storeQuestion(Request $request, Exam $exam)
    {
        $request->validate([
            'type' => 'required|in:multiple_choice,true_false,short_answer,essay,fill_blank',
            'question' => 'required|string',
            'options' => 'nullable|array',
            'correct_answer' => 'nullable|string',
            'marks' => 'required|numeric|min:0.5',
            'explanation' => 'nullable|string',
        ]);

        ExamQuestion::create([
            'exam_id' => $exam->id,
            'type' => $request->type,
            'question' => $request->question,
            'options' => $request->options,
            'correct_answer' => $request->correct_answer,
            'marks' => $request->marks,
            'explanation' => $request->explanation,
            'order' => $exam->questions()->count() + 1,
        ]);

        return back()->with('success', 'تم إضافة السؤال بنجاح');
    }

    public function take(Exam $exam)
    {
        $student = Auth::user()->student;
        if (!$student) abort(403);

        if (!$exam->isActive()) {
            return back()->with('error', 'الامتحان غير متاح حالياً');
        }

        $existingAttempts = ExamAttempt::where('exam_id', $exam->id)->where('student_id', $student->id)->count();
        if ($existingAttempts >= $exam->max_attempts) {
            return back()->with('error', 'لقد استنفذت جميع المحاولات المتاحة');
        }

        $attempt = ExamAttempt::create([
            'exam_id' => $exam->id,
            'student_id' => $student->id,
            'attempt_number' => $existingAttempts + 1,
            'started_at' => now(),
            'status' => 'in_progress',
        ]);

        $questions = $exam->shuffle_questions ? $exam->questions->shuffle() : $exam->questions;

        return view('exams.take', compact('exam', 'attempt', 'questions'));
    }

    public function submitExam(Request $request, ExamAttempt $attempt)
    {
        $request->validate([
            'answers' => 'required|array',
        ]);

        $totalScore = 0;
        $exam = $attempt->exam;

        DB::transaction(function () use ($request, $attempt, $exam, &$totalScore) {
            foreach ($request->answers as $questionId => $answer) {
                $question = ExamQuestion::find($questionId);
                if (!$question) continue;

                $isCorrect = null;
                $score = 0;

                if ($exam->auto_grade && in_array($question->type, ['multiple_choice', 'true_false', 'fill_blank'])) {
                    $isCorrect = strtolower(trim($answer)) === strtolower(trim($question->correct_answer));
                    $score = $isCorrect ? $question->marks : 0;
                    $totalScore += $score;
                }

                ExamAnswer::create([
                    'attempt_id' => $attempt->id,
                    'question_id' => $questionId,
                    'answer' => $answer,
                    'is_correct' => $isCorrect,
                    'score' => $score,
                ]);
            }

            $attempt->update([
                'completed_at' => now(),
                'total_score' => $totalScore,
                'percentage' => $exam->total_marks > 0 ? round(($totalScore / $exam->total_marks) * 100, 2) : 0,
                'status' => 'completed',
            ]);
        });

        if ($exam->show_results) {
            return redirect()->route('exams.result', $attempt)->with('success', 'تم تسليم الامتحان بنجاح');
        }

        return redirect()->route('exams.index')->with('success', 'تم تسليم الامتحان بنجاح');
    }

    public function result(ExamAttempt $attempt)
    {
        $attempt->load(['exam.questions', 'answers.question', 'student.user']);
        return view('exams.result', compact('attempt'));
    }

    public function publish(Exam $exam)
    {
        $exam->update(['is_published' => true, 'show_results' => true]);
        return back()->with('success', 'تم نشر الامتحان بنجاح');
    }

    public function destroy(Exam $exam)
    {
        $exam->delete();
        return redirect()->route('exams.index')->with('success', 'تم حذف الامتحان بنجاح');
    }
}
