@extends('layouts.developer.master')

@php
    $hideNavbar = true;
@endphp

@section('content')
    <!-- Sticky Exam Header -->
    <header class="navbar navbar-expand-lg border-bottom sticky-top py-3">
        <div class="container d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center">
                <i class="bi bi-code-square text-primary fs-3 me-2"></i>
                <h5 class="fw-bold mb-0 d-none d-md-block">{{ $exam->title }}</h5>
            </div>

            <div class="d-flex align-items-center bg-light px-4 py-2 rounded-4 shadow-sm border border-primary border-opacity-10">
                <i class="bi bi-clock-history text-primary me-2 fs-4"></i>
                <span id="timer" class="fw-bold fs-4 text-primary font-monospace">--:--</span>
            </div>

            <div>
                <button type="button" class="btn btn-outline-danger fw-bold px-4" data-bs-toggle="modal" data-bs-target="#quitModal">
                    <i class="bi bi-escape me-2"></i> Quit
                </button>
            </div>
        </div>
    </header>

    <main class="container py-5">
        <form id="examForm" action="{{ route('developer.attempts.submit', $attempt) }}" method="POST">
            @csrf
            <div class="row g-4 d-flex justify-content-center">
                <div class="col-lg-10">

                    @foreach ($questions as $question)
                        <div class="card p-5 border-0 shadow-sm mb-4 rounded-4">
                            <div class="d-flex justify-content-between align-items-start mb-4">
                                <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill fw-bold">
                                    Question {{ $loop->iteration }} of {{ $questions->count() }}
                                </span>
                                <span class="text-muted small fw-medium">Points: {{ $question->mark }}</span>
                            </div>

                            <h4 class="fw-bold mb-4">{{ $question->question_text }}</h4>

                            <div class="d-grid gap-3">
                                @foreach ($question->options as $option)
                                    <label class="form-check p-3 rounded-4 bg-light border-0 cursor-pointer d-flex align-items-center">
                                        <input class="form-check-input me-3 ms-0 mt-0" type="radio"
                                               name="answers[{{ $question->id }}]" value="{{ $option->id }}">
                                        <span class="form-check-label">{{ $option->option_text }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endforeach

                    <div class="text-end pt-4">
                        <button type="submit" class="btn btn-primary btn-lg shadow px-5 py-3 fw-bold">
                            Submit Exam <i class="bi bi-send-check ms-2"></i>
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </main>

    <!-- Quit Confirmation Modal -->
    <div class="modal fade" id="quitModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow rounded-4 p-3">
                <div class="modal-body text-center">
                    <div class="text-danger mb-4">
                        <i class="bi bi-exclamation-octagon fs-1"></i>
                    </div>
                    <h4 class="fw-bold mb-3">Quit Exam?</h4>
                    <p class="text-muted mb-4">Are you sure you want to quit? Your answers will not be saved and this will count as a failed attempt.</p>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-light w-100 py-2 rounded-3 fw-bold" data-bs-dismiss="modal">Cancel</button>
                        {{-- Quit = submit with no answers --}}
                        <form id="quitForm" action="{{ route('developer.attempts.submit', $attempt) }}" method="POST" class="w-100">
                            @csrf
                            <button type="submit" class="btn btn-danger w-100 py-2 rounded-3 fw-bold">Yes, Quit</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
<script>
    const form = document.getElementById('examForm');
    const timerElement = document.getElementById('timer');
    const storageKey = 'exam-attempt-{{ $attempt->id }}';
    const totalQuestions = {{ $questions->count() }};

    // Deadline based on the server's remaining seconds
    const deadline = Date.now() + @json($remainingSeconds) * 1000;
    let submitting = false;

    // ---------- Keep answers after a page refresh ----------
    const saved = JSON.parse(localStorage.getItem(storageKey) || '{}');

    Object.entries(saved).forEach(([name, value]) => {
        const input = form.querySelector(`input[name="${name}"][value="${value}"]`);
        if (input) input.checked = true;
    });

    form.addEventListener('change', (e) => {
        if (e.target.type !== 'radio') return;
        saved[e.target.name] = e.target.value;
        localStorage.setItem(storageKey, JSON.stringify(saved));
    });

    // ---------- Submit ----------
    function submitExam() {
        if (submitting) return;
        submitting = true;
        localStorage.removeItem(storageKey);
        form.submit(); // does not trigger the 'submit' event below
    }

    form.addEventListener('submit', (e) => {
        e.preventDefault();

        const answered = form.querySelectorAll('input[type="radio"]:checked').length;
        if (answered < totalQuestions &&
            !confirm(`You answered ${answered} of ${totalQuestions} questions. Submit anyway?`)) {
            return;
        }

        submitExam();
    });

    document.getElementById('quitForm').addEventListener('submit', () => {
        localStorage.removeItem(storageKey);
    });

    // ---------- Timer ----------
    function secondsLeft() {
        return Math.max(0, Math.round((deadline - Date.now()) / 1000));
    }

    function renderTimer() {
        const left = secondsLeft();
        const minutes = Math.floor(left / 60);
        const seconds = String(left % 60).padStart(2, '0');
        timerElement.textContent = `${minutes}:${seconds}`;

        if (left <= 300) { // last 5 minutes
            timerElement.classList.remove('text-primary');
            timerElement.classList.add('text-danger');
        }

        if (left === 0) {
            clearInterval(timerInterval);
            timerElement.textContent = 'Time is up!';
            submitExam(); // auto submit
        }
    }

    const timerInterval = setInterval(renderTimer, 1000);
    renderTimer();
</script>
@endsection