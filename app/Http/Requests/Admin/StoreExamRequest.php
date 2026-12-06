<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreExamRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'field_id' => ['required', 'integer', Rule::exists('fields', 'id')->whereNull('deleted_at')],
            'level' => ['required', 'in:junior,mid,senior'],
            'description' => ['nullable', 'string', 'max:2000'],
            'instructions' => ['nullable', 'array', 'max:30'],
            'instructions.*' => ['nullable', 'string', 'max:500'],
            'duration_minutes' => ['required', 'integer', 'min:1', 'max:600'],
            'pass_percentage' => ['required', 'integer', 'min:1', 'max:100'],
            'is_active' => ['nullable', 'boolean'],
            'action' => ['nullable', 'in:draft,publish'],
            'questions' => ['required', 'array', 'min:1'],
            'questions.*.type' => ['required', 'in:mcq,true_false'],
            'questions.*.question_text' => ['required', 'string', 'max:2000'],
            'questions.*.mark' => ['required', 'integer', 'min:1', 'max:1000'],
            'questions.*.correct_option' => ['required', 'integer', 'min:0'],
            'questions.*.options' => ['required', 'array', 'min:2', 'max:10'],
            'questions.*.options.*' => ['required', 'string', 'max:1000'],
        ];
    }

    public function attributes(): array
    {
        return [
            'field_id' => 'field',
            'duration_minutes' => 'total time',
            'pass_percentage' => 'pass mark',
            'instructions.*' => 'instruction',
            'questions.*.question_text' => 'question text',
            'questions.*.mark' => 'marks',
            'questions.*.options.*' => 'option',
        ];
    }

    public function messages(): array
    {
        return [
            'questions.required' => 'The exam must have at least one question.',
            'instructions.max' => 'An exam can have at most 30 instructions.',
            'questions.*.correct_option.required' => 'Please select the correct answer for every question.',
            'questions.*.options.min' => 'Every question needs at least 2 options.',
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator) {
                $questions = $this->input('questions');

                if (! is_array($questions)) {
                    return;
                }

                $number = 0;

                foreach ($questions as $key => $q) {
                    $number++;

                    if (! is_array($q)) {
                        continue;
                    }

                    $options = array_values(is_array($q['options'] ?? null) ? $q['options'] : []);
                    $correct = $q['correct_option'] ?? null;

                    if (is_numeric($correct) && (int) $correct >= count($options)) {
                        $validator->errors()->add(
                            "questions.$key.correct_option",
                            "Question $number: please select a valid correct answer."
                        );
                    }

                    if (($q['type'] ?? null) === 'true_false' && $options !== ['True', 'False']) {
                        $validator->errors()->add(
                            "questions.$key.options",
                            "Question $number: True/False options are invalid."
                        );
                    }

                    $normalized = array_map(fn ($o) => mb_strtolower(trim((string) $o)), $options);
                    if (count($normalized) !== count(array_unique($normalized))) {
                        $validator->errors()->add(
                            "questions.$key.options",
                            "Question $number: options must all be different."
                        );
                    }
                }
            },
        ];
    }
}