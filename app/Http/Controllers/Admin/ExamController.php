<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\Field;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ExamController extends Controller
{
    public function create(): View
    {
        $fields = Field::orderBy('name')->get();

        return view('admin.create-exam', compact('fields'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'field_id' => ['required', 'integer', 'exists:fields,id'],
            'level' => ['required', 'in:junior,mid,senior'],
            'description' => ['nullable', 'string', 'max:2000'],
            'duration_minutes' => ['required', 'integer', 'min:1', 'max:600'],
            'pass_percentage' => ['required', 'integer', 'min:1', 'max:100'],
            'is_active' => ['nullable', 'boolean'],
            'action' => ['nullable', 'in:draft,publish'],
            'questions' => ['required', 'array', 'min:1'],
            'questions.*.type' => ['required', 'in:mcq,true_false'],
            'questions.*.question_text' => ['required', 'string', 'max:2000'],
            'questions.*.mark' => ['required', 'integer', 'min:1', 'max:1000'],
            'questions.*.correct_option' => ['required', 'integer', 'min:0'],
            'questions.*.options' => ['required', 'array', 'min:2'],
            'questions.*.options.*' => ['required', 'string', 'max:1000'],
        ]);

        foreach ($validated['questions'] as $index => $qData) {
            $optionsCount = count($qData['options']);
            $correctIndex = (int) $qData['correct_option'];

            if ($correctIndex < 0 || $correctIndex >= $optionsCount) {
                return back()
                    ->withInput()
                    ->withErrors([
                        "questions.$index.correct_option" => 'Please select a valid correct option.',
                    ]);
            }
        }

        $action = $validated['action'] ?? 'publish';
        $isDraft = $action === 'draft';
        $isActive = $isDraft ? false : (bool) ($validated['is_active'] ?? false);

        DB::transaction(function () use ($validated, $isActive) {
            $exam = Exam::create([
                'field_id' => $validated['field_id'],
                'created_by' => auth()->id(),
                'title' => $validated['title'],
                'level' => $validated['level'],
                'description' => $validated['description'] ?? null,
                'duration_minutes' => $validated['duration_minutes'],
                'pass_percentage' => $validated['pass_percentage'],
                'is_active' => $isActive,
            ]);

            foreach ($validated['questions'] as $qData) {
                $question = $exam->questions()->create([
                    'type' => $qData['type'],
                    'question_text' => $qData['question_text'],
                    'mark' => $qData['mark'],
                ]);

                $correctIndex = (int) $qData['correct_option'];

                foreach (array_values($qData['options']) as $optIndex => $optionText) {
                    $question->options()->create([
                        'option_text' => $optionText,
                        'is_correct' => ($optIndex === $correctIndex),
                    ]);
                }
            }
        });

        $message = $isDraft
            ? 'Exam saved as draft.'
            : 'Exam published successfully.';

        return redirect()
            ->route('admin.exams.create')
            ->with('success', $message);
    }
}