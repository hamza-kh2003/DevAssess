<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreExamRequest;
use App\Models\Exam;
use App\Models\Field;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ExamController extends Controller
{
    public function create(): View
    {
        $fields = Field::orderBy('name')->get();

        return view('admin.create-exam', compact('fields'));
    }

    public function store(StoreExamRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $isDraft = ($validated['action'] ?? 'publish') === 'draft';
        $isActive = ! $isDraft && (bool) ($validated['is_active'] ?? false);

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

            // One row per instruction, in the order the admin wrote them (empty inputs are skipped)
            $exam->instructions()->createMany(
                collect($validated['instructions'] ?? [])
                    ->map(fn ($text) => trim((string) $text))
                    ->filter()
                    ->values()
                    ->map(fn ($text, $i) => [
                        'instruction_text' => $text,
                        'sort_order' => $i + 1,
                    ])
                    ->all()
            );

            foreach ($validated['questions'] as $qData) {
                $question = $exam->questions()->create([
                    'type' => $qData['type'],
                    'question_text' => $qData['question_text'],
                    'mark' => $qData['mark'],
                ]);

                $correctIndex = (int) $qData['correct_option'];

                $question->options()->createMany(
                    collect(array_values($qData['options']))
                        ->map(fn ($text, $i) => [
                            'option_text' => $text,
                            'is_correct' => $i === $correctIndex,
                        ])
                        ->all()
                );
            }
        });

        return redirect()
            ->route('admin.exams.create')
            ->with('success', $isDraft ? 'Exam saved as draft.' : 'Exam published successfully.');
    }
}