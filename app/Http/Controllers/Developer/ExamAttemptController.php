<?php

namespace App\Http\Controllers\Developer;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\ExamAnswer;
use App\Models\ExamResult;
use App\Models\Question;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ExamAttemptController extends Controller
{
    // Extra seconds accepted after the timer ends (slow internet / auto-submit delay)
    private const GRACE_SECONDS = 30;

    /**
     * Start a new attempt, or resume the one in progress.
     */
    public function start(Request $request, Exam $exam): RedirectResponse
    {
        abort_unless($exam->isAvailableNow(), 404);

        $userId = $request->user()->id;

        $attempt = ExamResult::where('user_id', $userId)
            ->where('exam_id', $exam->id)
            ->latest('id')
            ->first();

        if ($attempt && $attempt->status === 'in_progress') {
            if (! $this->isPastDeadline($attempt)) {
                return redirect()->route('developer.attempts.show', $attempt); // resume
            }

            $this->finish($attempt, [], 'expired');
        }

        // One attempt per exam
        if ($attempt) {
            return redirect()->route('developer.exams')
                ->with('error', 'You have already taken this exam.');
        }

        $attempt = ExamResult::create([
            'user_id' => $userId,
            'exam_id' => $exam->id,
            'started_at' => now(),
            'expires_at' => now()->addMinutes($exam->duration_minutes),
            'status' => 'in_progress',
        ]);

        return redirect()->route('developer.attempts.show', $attempt);
    }

    /**
     * The exam page: questions + timer.
     */
    public function show(Request $request, ExamResult $attempt): View|RedirectResponse
    {
        $this->ensureOwner($request, $attempt);

        // Already finished -> show the result
        if ($attempt->status !== 'in_progress') {
            return redirect()->route('developer.attempts.result', $attempt);
        }

        if ($this->isPastDeadline($attempt)) {
            $this->finish($attempt, [], 'expired');

            return redirect()->route('developer.attempts.result', $attempt);
        }

        $exam = Exam::withTrashed()->findOrFail($attempt->exam_id);
        $questions = $exam->questions()->with('options')->get();

        // Remaining time comes from the server, so refreshing the page doesn't reset the timer
        $remainingSeconds = max(0, (int) now()->diffInSeconds($attempt->expires_at, false));

        return view('developer.exam', compact('attempt', 'exam', 'questions', 'remainingSeconds'));
    }

    /**
     * Submit answers and grade the attempt.
     */
    public function submit(Request $request, ExamResult $attempt): RedirectResponse
    {
        $this->ensureOwner($request, $attempt);

        // Double submit / already finished -> just show the result
        if ($attempt->status !== 'in_progress') {
            return redirect()->route('developer.attempts.result', $attempt);
        }

        if ($this->isPastDeadline($attempt)) {
            // Too late: answers are not accepted (protects against stopping the timer)
            $this->finish($attempt, [], 'expired');

            return redirect()->route('developer.attempts.result', $attempt);
        }

        $answers = $request->input('answers', []);
        $this->finish($attempt, is_array($answers) ? $answers : [], 'submitted');

        return redirect()->route('developer.attempts.result', $attempt);
    }

    /**
     * The result page.
     */
    public function result(Request $request, ExamResult $attempt): View|RedirectResponse
    {
        $this->ensureOwner($request, $attempt);

        // Still running -> back to the exam
        if ($attempt->status === 'in_progress') {
            if (! $this->isPastDeadline($attempt)) {
                return redirect()->route('developer.attempts.show', $attempt);
            }

            $this->finish($attempt, [], 'expired');
            $attempt->refresh();
        }

        $exam = Exam::withTrashed()->find($attempt->exam_id);

        $totalQuestions = $attempt->answers()->count();
        $correctCount = $attempt->answers()->where('is_correct', true)->count();
        $answeredCount = $attempt->answers()->whereNotNull('selected_option_id')->count();
        $wrongCount = $totalQuestions - $correctCount;          // wrong + unanswered
        $unansweredCount = $totalQuestions - $answeredCount;

        // Time taken, never more than the exam duration
        $secondsTaken = $attempt->started_at->diffInSeconds($attempt->submitted_at ?? now());
        $minutesTaken = min(
            (int) ceil($secondsTaken / 60),
            (int) ($exam->duration_minutes ?? PHP_INT_MAX)
        );

        return view('developer.result', compact(
            'attempt',
            'exam',
            'totalQuestions',
            'correctCount',
            'wrongCount',
            'unansweredCount',
            'minutesTaken'
        ));
    }

    /**
     * Grade the attempt and save every answer.
     */
    private function finish(ExamResult $attempt, array $answers, string $status): void
    {
        DB::transaction(function () use ($attempt, $answers, $status) {
            // Lock the row so a double submit can't grade the same attempt twice
            $locked = ExamResult::whereKey($attempt->id)->lockForUpdate()->first();

            if (! $locked || $locked->status !== 'in_progress') {
                return;
            }

            $exam = Exam::withTrashed()->find($locked->exam_id);
            $questions = Question::where('exam_id', $locked->exam_id)->with('options')->get();

            $score = 0;
            $totalMarks = 0;

            foreach ($questions as $question) {
                $totalMarks += $question->mark;

                // Only accept an option that really belongs to this question
                $selectedId = (int) ($answers[$question->id] ?? 0);
                $selected = $question->options->firstWhere('id', $selectedId);

                $isCorrect = (bool) ($selected?->is_correct);
                $marks = $isCorrect ? $question->mark : 0;
                $score += $marks;

                ExamAnswer::create([
                    'exam_result_id' => $locked->id,
                    'question_id' => $question->id,
                    'selected_option_id' => $selected?->id,
                    'is_correct' => $isCorrect,
                    'marks_awarded' => $marks,
                ]);
            }

            $percentage = $totalMarks > 0 ? round($score / $totalMarks * 100, 2) : 0;

            $locked->update([
                'status' => $status,
                'submitted_at' => now(),
                'score' => $score,
                'total_marks' => $totalMarks,
                'percentage' => $percentage,
                'passed' => $percentage >= ($exam->pass_percentage ?? 100),
            ]);
        });
    }

    private function ensureOwner(Request $request, ExamResult $attempt): void
    {
        abort_unless((int) $attempt->user_id === (int) $request->user()->id, 404);
    }

    private function isPastDeadline(ExamResult $attempt): bool
    {
        return now()->gt($attempt->expires_at->copy()->addSeconds(self::GRACE_SECONDS));
    }
}