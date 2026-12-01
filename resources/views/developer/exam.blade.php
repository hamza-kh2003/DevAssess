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
                <h5 class="fw-bold mb-0 d-none d-md-block">React.js Advanced Patterns</h5>
            </div>
            
            <div class="d-flex align-items-center bg-light px-4 py-2 rounded-4 shadow-sm border border-primary border-opacity-10">
                <i class="bi bi-clock-history text-primary me-2 fs-4"></i>
                <span id="timer" class="fw-bold fs-4 text-primary font-monospace">45:00</span>
            </div>

            <div>
                <button type="button" class="btn btn-outline-danger fw-bold px-4" data-bs-toggle="modal" data-bs-target="#quitModal">
                    <i class="bi bi-escape me-2"></i> Quit
                </button>
            </div>
        </div>
    </header>
<main class="container py-5">
        <form id="examForm" action="result.html" method="GET">
            <div class="row g-4 d-flex justify-content-center">
                <div class="col-lg-10">
                    
                    <!-- Question 1: Multiple Choice -->
                    <div class="card p-5 border-0 shadow-sm mb-4 rounded-4">
                        <div class="d-flex justify-content-between align-items-start mb-4">
                            <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill fw-bold">Question 1 of 30</span>
                            <span class="text-muted small fw-medium">Points: 2.0</span>
                        </div>
                        <h4 class="fw-bold mb-4">What is the primary purpose of the `useMemo` hook in React?</h4>
                        <div class="d-grid gap-3">
                            <label class="form-check p-3 rounded-4 bg-light border-0 cursor-pointer d-flex align-items-center">
                                <input class="form-check-input me-3 ms-0 mt-0" type="radio" name="q1" id="q1a" required>
                                <span class="form-check-label">To perform side effects in functional components.</span>
                            </label>
                            <label class="form-check p-3 rounded-4 bg-light border-0 cursor-pointer d-flex align-items-center">
                                <input class="form-check-input me-3 ms-0 mt-0" type="radio" name="q1" id="q1b">
                                <span class="form-check-label">To memoize expensive calculations and prevent unnecessary re-renders.</span>
                            </label>
                            <label class="form-check p-3 rounded-4 bg-light border-0 cursor-pointer d-flex align-items-center">
                                <input class="form-check-input me-3 ms-0 mt-0" type="radio" name="q1" id="q1c">
                                <span class="form-check-label">To create a direct reference to a DOM elements.</span>
                            </label>
                            <label class="form-check p-3 rounded-4 bg-light border-0 cursor-pointer d-flex align-items-center">
                                <input class="form-check-input me-3 ms-0 mt-0" type="radio" name="q1" id="q1d">
                                <span class="form-check-label">To manage global state across the entire application.</span>
                            </label>
                        </div>
                    </div>

                    <!-- Question 2: True/False -->
                    <div class="card p-5 border-0 shadow-sm mb-4 rounded-4">
                        <div class="d-flex justify-content-between align-items-start mb-4">
                            <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill fw-bold">Question 2 of 30</span>
                            <span class="text-muted small fw-medium">Points: 1.0</span>
                        </div>
                        <h4 class="fw-bold mb-4">True or False: React hooks can be used inside class components.</h4>
                        <div class="d-grid gap-3">
                            <label class="form-check p-3 rounded-4 bg-light border-0 cursor-pointer d-flex align-items-center">
                                <input class="form-check-input me-3 ms-0 mt-0" type="radio" name="q2" id="q2t">
                                <span class="form-check-label">True</span>
                            </label>
                            <label class="form-check p-3 rounded-4 bg-light border-0 cursor-pointer d-flex align-items-center">
                                <input class="form-check-input me-3 ms-0 mt-0" type="radio" name="q2" id="q2f">
                                <span class="form-check-label">False</span>
                            </label>
                        </div>
                    </div>

                    <!-- Question 3: Multiple Choice -->
                    <div class="card p-5 border-0 shadow-sm mb-4 rounded-4">
                        <div class="d-flex justify-content-between align-items-start mb-4">
                            <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill fw-bold">Question 3 of 30</span>
                            <span class="text-muted small fw-medium">Points: 2.0</span>
                        </div>
                        <h4 class="fw-bold mb-4">Which of the following describes a "Controlled Component" in React?</h4>
                        <div class="d-grid gap-3">
                            <label class="form-check p-3 rounded-4 bg-light border-0 cursor-pointer d-flex align-items-center">
                                <input class="form-check-input me-3 ms-0 mt-0" type="radio" name="q3" id="q3a">
                                <span class="form-check-label">A component that maintains its own internal state.</span>
                            </label>
                            <label class="form-check p-3 rounded-4 bg-light border-0 cursor-pointer d-flex align-items-center">
                                <input class="form-check-input me-3 ms-0 mt-0" type="radio" name="q3" id="q3b">
                                <span class="form-check-label">A component whose value is driven by React state and updated via a change handler.</span>
                            </label>
                            <label class="form-check p-3 rounded-4 bg-light border-0 cursor-pointer d-flex align-items-center">
                                <input class="form-check-input me-3 ms-0 mt-0" type="radio" name="q3" id="q3c">
                                <span class="form-check-label">A component used for server-side rendering exclusively.</span>
                            </label>
                        </div>
                    </div>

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
                    <p class="text-muted mb-4">Are you sure you want to quit? Your progress will not be saved and this will count as a failed attempt.</p>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-light w-100 py-2 rounded-3 fw-bold" data-bs-dismiss="modal">Cancel</button>
                        <a href="dashboard.html" class="btn btn-danger w-100 py-2 rounded-3 fw-bold">Yes, Quit</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Simple JS Timer -->
    <script>
        const durationInMinutes = 45;
        let time = durationInMinutes * 60;
        const timerElement = document.getElementById('timer');

        function updateTimer() {
            const minutes = Math.floor(time / 60);
            let seconds = time % 60;
            seconds = seconds < 10 ? '0' + seconds : seconds;
            
            timerElement.innerHTML = `${minutes}:${seconds}`;

            if (time <= 300) { // 5 minutes left
                timerElement.classList.remove('text-primary');
                timerElement.classList.add('text-danger');
            }

            if (time === 0) {
                clearInterval(timerInterval);
                alert('Time is up! Your exam will be submitted automatically.');
                document.getElementById('examForm').submit();
            }
            time--;
        }

        const timerInterval = setInterval(updateTimer, 1000);
    </script>
    @endsection