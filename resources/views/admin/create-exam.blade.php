@extends('layouts.admin.master')

@section('content')
<main class="main-wrapper">
    <!-- Header -->
   @include('layouts.admin.navbar')

    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="d-flex align-items-center">
            <a href="{{ route('admin.exams-management') }}" class="btn btn-light btn-sm border me-3 rounded-2">
                <i class="bi bi-arrow-left"></i>
            </a>
            <h5 class="fw-bold mb-0">Create New Exam</h5>
        </div>
        <div class="d-flex align-items-center">
            <button type="submit" form="examCreateForm" name="action" value="draft"
                    class="btn btn-success fw-bold px-4 rounded-3 shadow-none btn-sm">
                <i class="bi bi-save me-2"></i> Save Draft
            </button>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger border-0 shadow-sm rounded-3 mb-4">
            <div class="fw-bold mb-1">Please fix the following errors:</div>
            <ul class="mb-0 small">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (session('success'))
        <div class="alert alert-success border-0 shadow-sm rounded-3 mb-4">
            {{ session('success') }}
        </div>
    @endif

    @php
        $oldQuestions = old('questions');
        if (!is_array($oldQuestions) || count($oldQuestions) === 0) {
            $oldQuestions = [
                1 => [
                    'type' => 'mcq',
                    'question_text' => '',
                    'mark' => 2,
                    'correct_option' => 0,
                    'options' => ['', ''],
                ],
            ];
        }
    @endphp

    <form id="examCreateForm" action="{{ route('admin.exams.store') }}" method="POST">
        @csrf
        <div class="row g-4 mb-5">
            <div class="col-lg-8">
                <!-- General Info -->
                <div class="card p-5 border-0 shadow-sm mb-4">
                    <h5 class="fw-bold mb-4">Exam Details</h5>
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label for="title" class="form-label fw-medium">Exam Title</label>
                            <input type="text" name="title" id="title"
                                   value="{{ old('title') }}"
                                   class="form-control py-3 @error('title') is-invalid @enderror"
                                   placeholder="e.g. Laravel Intermediate" required>
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="field_id" class="form-label fw-medium">Field</label>
                            <select name="field_id" id="field_id"
                                    class="form-select py-3 @error('field_id') is-invalid @enderror" required>
                                <option value="">Select Field</option>
                                @foreach ($fields as $field)
                                    <option value="{{ $field->id }}" @selected(old('field_id') == $field->id)>
                                        {{ $field->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('field_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="level" class="form-label fw-medium">Target Level</label>
                            <select name="level" id="level"
                                    class="form-select py-3 @error('level') is-invalid @enderror" required>
                                <option value="">Select Level</option>
                                <option value="junior" @selected(old('level') === 'junior')>Junior</option>
                                <option value="mid" @selected(old('level') === 'mid')>Mid</option>
                                <option value="senior" @selected(old('level') === 'senior')>Senior</option>
                            </select>
                            @error('level')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-12">
                            <label for="description" class="form-label fw-medium">Description</label>
                            <textarea name="description" id="description" rows="4"
                                      class="form-control @error('description') is-invalid @enderror"
                                      placeholder="Briefly describe the exam...">{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-12">
                            @php
                                $oldInstructions = old('instructions');
                                if (! is_array($oldInstructions) || count($oldInstructions) === 0) {
                                    $oldInstructions = [''];
                                }
                            @endphp

                            <label class="form-label fw-medium">Instructions</label>

                            <div id="instructionContainer">
                                @foreach ($oldInstructions as $instructionText)
                                    <div class="input-group mb-2 instruction-row">
                                        <span class="input-group-text fw-bold instruction-number">{{ $loop->iteration }}</span>
                                        <input type="text" name="instructions[]" value="{{ $instructionText }}"
                                               class="form-control @error('instructions.' . $loop->index) is-invalid @enderror"
                                               placeholder="e.g. Do not refresh the page during the exam." maxlength="500">
                                        <button type="button" class="btn btn-outline-danger" onclick="removeInstruction(this)">
                                            <i class="bi bi-x-lg"></i>
                                        </button>
                                    </div>
                                @endforeach
                            </div>

                            <button type="button" class="btn btn-outline-primary btn-sm fw-bold border-0" onclick="addInstruction()">
                                <i class="bi bi-plus-circle me-1"></i> Add Instruction
                            </button>
                            <div class="form-text">Developers will see these before starting the exam. Press Enter to add the next one. Empty rows are ignored.</div>
                        </div>
                    </div>
                </div>

                <!-- Question Builder -->
                <div id="questionWrapper">
                    <div class="mb-4 d-flex justify-content-between align-items-center">
                        <h5 class="fw-bold mb-0">Questions (<span id="qCount">{{ count($oldQuestions) }}</span>)</h5>
                        <div class="dropdown">
                            <button class="btn btn-outline-primary btn-sm px-3 py-2 fw-bold" type="button" data-bs-toggle="dropdown">
                                <i class="bi bi-plus-lg me-1"></i> Add Question
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 mt-2">
                                <li>
                                    <a class="dropdown-item py-2" href="javascript:void(0)" onclick="addQuestion('mcq')">
                                        <i class="bi bi-check2-circle me-2"></i> Multiple Choice
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item py-2" href="javascript:void(0)" onclick="addQuestion('true_false')">
                                        <i class="bi bi-toggle-on me-2"></i> True / False
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <div id="questionContainer">
                        @php $visibleIndex = 0; @endphp
                        @foreach ($oldQuestions as $key => $qData)
                            @php
                                $visibleIndex++;
                                $qId = is_numeric($key) ? (int) $key : $visibleIndex;
                                $qType = ($qData['type'] ?? 'mcq') === 'true_false' ? 'true_false' : 'mcq';
                                $qText = $qData['question_text'] ?? '';
                                $qMark = $qData['mark'] ?? 2;
                                $selectedOption = (int) ($qData['correct_option'] ?? 0);
                                $qOptions = is_array($qData['options'] ?? null) ? array_values($qData['options']) : ['', ''];
                            @endphp

                            <div class="card p-5 border-0 shadow-sm mb-4 question-item position-relative" id="q-{{ $qId }}" data-index="{{ $qId }}">
                                <input type="hidden" name="questions[{{ $qId }}][type]" value="{{ $qType }}">

                                <div class="position-absolute top-0 end-0 p-3 mt-2 me-2">
                                    <button type="button" class="btn btn-outline-danger btn-sm border-0" onclick="removeQuestion({{ $qId }})">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>

                                <div class="row g-3 align-items-end mb-4">
                                    <div class="col-md-9">
                                        <label class="form-label fw-medium small text-muted text-uppercase ls-wide q-label">
                                            Question {{ $visibleIndex }}
                                        </label>
                                        <input type="text" name="questions[{{ $qId }}][question_text]"
                                               value="{{ $qText }}"
                                               class="form-control" placeholder="What is the output of...?" required>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label fw-medium">Marks</label>
                                        <input type="number" name="questions[{{ $qId }}][mark]"
                                               value="{{ $qMark }}" class="form-control" min="1" required>
                                    </div>
                                </div>

                                @if ($qType === 'mcq')
                                    <div class="options-container">
                                        @foreach ($qOptions as $optIdx => $optText)
                                            @php $letter = chr(65 + $optIdx); @endphp
                                            <div class="row g-3 mb-2 align-items-center option-row">
                                                <div class="col-1 text-center">
                                                    <input type="radio" name="questions[{{ $qId }}][correct_option]"
                                                           value="{{ $optIdx }}" class="form-check-input"
                                                           @checked($selectedOption === $optIdx)>
                                                </div>
                                                <div class="col-10">
                                                    <input type="text" name="questions[{{ $qId }}][options][{{ $optIdx }}]"
                                                           value="{{ $optText }}"
                                                           class="form-control bg-light"
                                                           placeholder="Option {{ $letter }}"
                                                           required>
                                                </div>
                                                <div class="col-1">
                                                    @if ($optIdx >= 2)
                                                        <button type="button" class="btn btn-outline-danger btn-sm border-0"
                                                                onclick="removeOption(this, {{ $qId }})">
                                                            <i class="bi bi-x-lg"></i>
                                                        </button>
                                                    @endif
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>

                                    <div class="mt-3">
                                        <button type="button" class="btn btn-outline-primary btn-sm fw-bold border-0" onclick="addOption({{ $qId }})">
                                            <i class="bi bi-plus-circle me-1"></i> Add Another Option
                                        </button>
                                    </div>
                                @else
                                    <div class="options-container">
                                        <div class="row g-3 mb-2 align-items-center">
                                            <div class="col-1 text-center">
                                                <input type="radio" name="questions[{{ $qId }}][correct_option]"
                                                       value="0" class="form-check-input" @checked($selectedOption === 0)>
                                            </div>
                                            <div class="col-11">
                                                <input type="hidden" name="questions[{{ $qId }}][options][0]" value="True">
                                                <input type="text" class="form-control bg-light" value="True" readonly>
                                            </div>
                                        </div>
                                        <div class="row g-3 mb-2 align-items-center">
                                            <div class="col-1 text-center">
                                                <input type="radio" name="questions[{{ $qId }}][correct_option]"
                                                       value="1" class="form-check-input" @checked($selectedOption === 1)>
                                            </div>
                                            <div class="col-11">
                                                <input type="hidden" name="questions[{{ $qId }}][options][1]" value="False">
                                                <input type="text" class="form-control bg-light" value="False" readonly>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Settings Sidebar -->
            <div class="col-lg-4">
                <div class="card p-5 border-0 shadow-sm sticky-top" style="top: 100px;">
                    <h5 class="fw-bold mb-4">Exam Settings</h5>

                    <div class="mb-4">
                        <label for="duration_minutes" class="form-label fw-medium">Total Time (Minutes)</label>
                        <input type="number" name="duration_minutes" id="duration_minutes"
                               value="{{ old('duration_minutes', 45) }}" min="1" max="600"
                               class="form-control py-3 @error('duration_minutes') is-invalid @enderror" required>
                        @error('duration_minutes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="pass_percentage" class="form-label fw-medium">Pass Mark (%)</label>
                        <input type="number" name="pass_percentage" id="pass_percentage"
                               value="{{ old('pass_percentage', 70) }}" min="1" max="100"
                               class="form-control py-3 @error('pass_percentage') is-invalid @enderror" required>
                        @error('pass_percentage')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-medium">Status</label>
                        <div class="form-check form-switch p-3 bg-light rounded-3 d-flex justify-content-between align-items-center ps-5">
                            <label class="form-check-label fw-bold mt-1" for="is_active">Active</label>
                            <input type="hidden" name="is_active" value="0">
                            <input class="form-check-input shadow-none" type="checkbox"
                                   name="is_active" id="is_active" value="1"
                                   @checked(old('is_active', true))>
                        </div>
                    </div>

                    <button type="submit" name="action" value="publish"
                            class="btn btn-primary w-100 py-3 fw-bold rounded-3 shadow-sm mb-3">
                        Publish Exam <i class="bi bi-rocket-takeoff ms-2"></i>
                    </button>
                </div>
            </div>
        </div>
    </form>
</main>
@endsection

@section('js')
<script>
    const initialIds = Array.from(document.querySelectorAll('#questionContainer .question-item'))
        .map(el => parseInt(el.dataset.index || el.id.replace('q-', ''), 10))
        .filter(n => !Number.isNaN(n));

    let questionSeq = initialIds.length ? Math.max(...initialIds) : 1;

    function refreshQuestionNumbers() {
        const items = document.querySelectorAll('#questionContainer .question-item');
        document.getElementById('qCount').innerText = items.length;

        items.forEach((item, idx) => {
            const label = item.querySelector('.q-label');
            if (label) {
                label.innerText = `Question ${idx + 1}`;
            }
        });
    }

    function removeQuestion(id) {
        const items = document.querySelectorAll('#questionContainer .question-item');
        if (items.length <= 1) {
            alert('An exam must have at least one question.');
            return;
        }

        if (confirm('Are you sure you want to remove this question?')) {
            const q = document.getElementById(`q-${id}`);
            if (q) {
                q.remove();
                refreshQuestionNumbers();
            }
        }
    }

    function reindexOptions(qId) {
        const rows = document.querySelectorAll(`#q-${qId} .options-container .option-row`);
        rows.forEach((row, idx) => {
            const radio = row.querySelector('input[type="radio"]');
            const textInput = row.querySelector('input[type="text"]');
            const alphabet = String.fromCharCode(65 + idx);

            if (radio) {
                radio.name = `questions[${qId}][correct_option]`;
                radio.value = idx;
            }
            if (textInput) {
                textInput.name = `questions[${qId}][options][${idx}]`;
                textInput.placeholder = `Option ${alphabet}`;
            }
        });
    }

    function removeOption(btn, qId) {
        const container = document.querySelector(`#q-${qId} .options-container`);
        const rows = container.querySelectorAll('.option-row');
        if (rows.length <= 2) {
            alert('A multiple-choice question must have at least 2 options.');
            return;
        }

        btn.closest('.option-row').remove();
        reindexOptions(qId);
    }

    function addOption(qId) {
        const container = document.querySelector(`#q-${qId} .options-container`);
        const currentCount = container.querySelectorAll('.option-row').length;
        const alphabet = String.fromCharCode(65 + currentCount);

        const div = document.createElement('div');
        div.className = 'row g-3 mb-2 align-items-center option-row';
        div.innerHTML = `
            <div class="col-1 text-center">
                <input type="radio" name="questions[${qId}][correct_option]" value="${currentCount}" class="form-check-input">
            </div>
            <div class="col-10">
                <input type="text" name="questions[${qId}][options][${currentCount}]"
                       class="form-control bg-light" placeholder="Option ${alphabet}" required>
            </div>
            <div class="col-1">
                <button type="button" class="btn btn-outline-danger btn-sm border-0"
                        onclick="removeOption(this, ${qId})">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
        `;
        container.appendChild(div);
        reindexOptions(qId);
    }

    function addQuestion(type) {
        questionSeq++;
        const qId = questionSeq;
        const container = document.getElementById('questionContainer');
        const currentVisibleCount = container.querySelectorAll('.question-item').length + 1;

        const div = document.createElement('div');
        div.id = `q-${qId}`;
        div.className = 'card p-5 border-0 shadow-sm mb-4 question-item position-relative';
        div.dataset.index = qId;

        let optionsHtml = '';

        if (type === 'mcq') {
            optionsHtml = `
                <div class="options-container">
                    <div class="row g-3 mb-2 align-items-center option-row">
                        <div class="col-1 text-center">
                            <input type="radio" name="questions[${qId}][correct_option]" value="0" class="form-check-input" checked>
                        </div>
                        <div class="col-10">
                            <input type="text" name="questions[${qId}][options][0]" class="form-control bg-light"
                                   placeholder="Option A" required>
                        </div>
                        <div class="col-1"></div>
                    </div>
                    <div class="row g-3 mb-2 align-items-center option-row">
                        <div class="col-1 text-center">
                            <input type="radio" name="questions[${qId}][correct_option]" value="1" class="form-check-input">
                        </div>
                        <div class="col-10">
                            <input type="text" name="questions[${qId}][options][1]" class="form-control bg-light"
                                   placeholder="Option B" required>
                        </div>
                        <div class="col-1"></div>
                    </div>
                </div>
                <div class="mt-3">
                    <button type="button" class="btn btn-outline-primary btn-sm fw-bold border-0" onclick="addOption(${qId})">
                        <i class="bi bi-plus-circle me-1"></i> Add Another Option
                    </button>
                </div>
            `;
        } else {
            optionsHtml = `
                <div class="options-container">
                    <div class="row g-3 mb-2 align-items-center">
                        <div class="col-1 text-center">
                            <input type="radio" name="questions[${qId}][correct_option]" value="0" class="form-check-input" checked>
                        </div>
                        <div class="col-11">
                            <input type="hidden" name="questions[${qId}][options][0]" value="True">
                            <input type="text" class="form-control bg-light" value="True" readonly>
                        </div>
                    </div>
                    <div class="row g-3 mb-2 align-items-center">
                        <div class="col-1 text-center">
                            <input type="radio" name="questions[${qId}][correct_option]" value="1" class="form-check-input">
                        </div>
                        <div class="col-11">
                            <input type="hidden" name="questions[${qId}][options][1]" value="False">
                            <input type="text" class="form-control bg-light" value="False" readonly>
                        </div>
                    </div>
                </div>
            `;
        }

        div.innerHTML = `
            <input type="hidden" name="questions[${qId}][type]" value="${type}">
            <div class="position-absolute top-0 end-0 p-3 mt-2 me-2">
                <button type="button" class="btn btn-outline-danger btn-sm border-0" onclick="removeQuestion(${qId})">
                    <i class="bi bi-trash"></i>
                </button>
            </div>
            <div class="row g-3 align-items-end mb-4">
                <div class="col-md-9">
                    <label class="form-label fw-medium small text-muted text-uppercase ls-wide q-label">
                        Question ${currentVisibleCount}
                    </label>
                    <input type="text" name="questions[${qId}][question_text]" class="form-control"
                           placeholder="Enter question text..." required>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-medium">Marks</label>
                    <input type="number" name="questions[${qId}][mark]" class="form-control" value="2" min="1" required>
                </div>
            </div>
            ${optionsHtml}
        `;

        container.appendChild(div);
        refreshQuestionNumbers();
    }

    // ---------- Instructions ----------
    function refreshInstructionNumbers() {
        document.querySelectorAll('#instructionContainer .instruction-number')
            .forEach((el, idx) => el.innerText = idx + 1);
    }

    function addInstruction() {
        const container = document.getElementById('instructionContainer');

        const div = document.createElement('div');
        div.className = 'input-group mb-2 instruction-row';
        div.innerHTML = `
            <span class="input-group-text fw-bold instruction-number"></span>
            <input type="text" name="instructions[]" class="form-control"
                   placeholder="e.g. Do not refresh the page during the exam." maxlength="500">
            <button type="button" class="btn btn-outline-danger" onclick="removeInstruction(this)">
                <i class="bi bi-x-lg"></i>
            </button>
        `;

        container.appendChild(div);
        refreshInstructionNumbers();
        div.querySelector('input').focus();
    }

    function removeInstruction(btn) {
        const rows = document.querySelectorAll('#instructionContainer .instruction-row');

        // Keep at least one row: just clear it instead of removing it
        if (rows.length <= 1) {
            rows[0].querySelector('input').value = '';
            return;
        }

        btn.closest('.instruction-row').remove();
        refreshInstructionNumbers();
    }

    // Enter in an instruction adds a new row instead of submitting the form
    document.getElementById('instructionContainer').addEventListener('keydown', function (e) {
        if (e.key === 'Enter' && e.target.name === 'instructions[]') {
            e.preventDefault();
            addInstruction();
        }
    });

    // Prevent double submit (setTimeout so name="action" is still sent)
    document.getElementById('examCreateForm').addEventListener('submit', function () {
        setTimeout(() => {
            document.querySelectorAll('button[type="submit"]').forEach(b => b.disabled = true);
        }, 0);
    });
</script>
@endsection