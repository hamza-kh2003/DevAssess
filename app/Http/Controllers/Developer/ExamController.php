<?php

namespace App\Http\Controllers\Developer;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\Field;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ExamController extends Controller
{
    public function index(Request $request): View
    {
        $userId = $request->user()->id;

        $query = Exam::query()
            ->with('field')
            ->withCount('questions')
            ->where('is_active', true)
            // Hide exams this developer already finished (they appear in History)
            ->whereDoesntHave('results', fn ($q) => $q
                ->where('user_id', $userId)
                ->where('status', '!=', 'in_progress'))
            // Mark exams this developer started but didn't finish
            ->withExists(['results as has_in_progress' => fn ($q) => $q
                ->where('user_id', $userId)
                ->where('status', 'in_progress')]);

        if ($request->filled('search')) {
            $search = trim($request->string('search')->toString());
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('field')) {
            $query->where('field_id', $request->integer('field'));
        }

        if ($request->filled('level')) {
            $query->where('level', $request->string('level')->toString());
        }

        $exams = $query->latest()->get();
        $fields = Field::orderBy('name')->get();

        return view('developer.exams', compact('exams', 'fields'));
    }

        public function instructions(Exam $exam): View
    {
        // Active AND inside the starts_at / ends_at window
        abort_unless($exam->isAvailableNow(), 404);

        $exam->load(['field', 'instructions'])
            ->loadCount([
                'questions',
                'questions as mcq_count' => fn ($q) => $q->where('type', 'mcq'),
                'questions as true_false_count' => fn ($q) => $q->where('type', 'true_false'),
            ])
            ->loadSum('questions', 'mark');
            

        return view('developer.instructions', compact('exam'));
    }
}