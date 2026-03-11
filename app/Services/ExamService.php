<?php

namespace App\Services;

use App\Models\Exam;
use App\Models\ExamResult;
use App\Models\ExamAnswer;
use App\Models\Question;
use Illuminate\Support\Facades\DB;

class ExamService
{
    public function createExam(array $data): Exam
    {
        return Exam::create($data);
    }

    public function addQuestion(Exam $exam, array $data): Question
    {
        $data['exam_id'] = $exam->id;
        $data['school_id'] = $exam->school_id;
        $data['subject_id'] = $exam->subject_id;
        $data['order'] = $exam->questions()->count() + 1;

        return Question::create($data);
    }

    public function startExam(Exam $exam, int $studentId): ExamResult
    {
        $attemptNumber = ExamResult::where('exam_id', $exam->id)
            ->where('student_id', $studentId)
            ->count() + 1;

        return ExamResult::create([
            'exam_id' => $exam->id,
            'student_id' => $studentId,
            'status' => 'in_progress',
            'attempt_number' => $attemptNumber,
        ]);
    }

    public function submitAnswer(ExamResult $result, int $questionId, string $answer): ExamAnswer
    {
        $question = Question::findOrFail($questionId);
        $isCorrect = $this->checkAnswer($question, $answer);
        $marks = $isCorrect ? $question->marks : 0;

        return ExamAnswer::updateOrCreate(
            [
                'exam_result_id' => $result->id,
                'question_id' => $questionId,
            ],
            [
                'answer' => $answer,
                'is_correct' => $isCorrect,
                'marks_obtained' => $marks,
            ]
        );
    }

    public function finishExam(ExamResult $result): ExamResult
    {
        $answers = $result->answers;
        $totalQuestions = $result->exam->questions()->count();

        $result->update([
            'total_score' => $answers->sum('marks_obtained'),
            'correct_answers' => $answers->where('is_correct', true)->count(),
            'wrong_answers' => $answers->where('is_correct', false)->count(),
            'unanswered' => $totalQuestions - $answers->count(),
            'status' => 'completed',
        ]);

        return $result->fresh();
    }

    public function autoGrade(ExamResult $result): ExamResult
    {
        $result->update(['status' => 'graded']);
        return $result->fresh();
    }

    private function checkAnswer(Question $question, string $answer): bool
    {
        if (in_array($question->type, ['multiple_choice', 'true_false'])) {
            return strtolower(trim($answer)) === strtolower(trim($question->correct_answer));
        }
        return false; // Short answer and essay need manual grading
    }
}
