@extends('layouts.developer.master')

@section('content')
    <!-- Main Content -->
    <main class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card p-5 border-0 shadow-lg">
                    <div class="text-center mb-5">
                        <div class="bg-primary bg-opacity-10 p-4 rounded-circle d-inline-block mb-3">
                            <i class="bi bi-clipboard-check text-primary fs-1"></i>
                        </div>
                        <h2 class="fw-bold">React.js Advanced Patterns</h2>
                        <p class="text-muted fs-5">Please read the instructions carefully before starting the exam.</p>
                    </div>

                    <div class="row g-4 mb-5">
                        <div class="col-md-4">
                            <div class="text-center p-3 bg-light rounded-4">
                                <h6 class="text-muted small fw-bold text-uppercase mb-2">Duration</h6>
                                <h5 class="fw-bold mb-0">45 Minutes</h5>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="text-center p-3 bg-light rounded-4">
                                <h6 class="text-muted small fw-bold text-uppercase mb-2">Questions</h6>
                                <h5 class="fw-bold mb-0">30 MCQ</h5>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="text-center p-3 bg-light rounded-4">
                                <h6 class="text-muted small fw-bold text-uppercase mb-2">Passing Mark</h6>
                                <h5 class="fw-bold mb-0">70%</h5>
                            </div>
                        </div>
                    </div>

                    <div class="mb-5">
                        <h5 class="fw-bold mb-4">Exam Guidelines:</h5>
                        <ul class="list-unstyled">
                            <li class="mb-3 d-flex">
                                <i class="bi bi-check-circle-fill text-success me-3 mt-1"></i>
                                <span>Do not refresh the page or navigate away during the exam.</span>
                            </li>
                            <li class="mb-3 d-flex">
                                <i class="bi bi-check-circle-fill text-success me-3 mt-1"></i>
                                <span>All questions are multiple choice or True/False.</span>
                            </li>
                            <li class="mb-3 d-flex">
                                <i class="bi bi-check-circle-fill text-success me-3 mt-1"></i>
                                <span>The timer will start as soon as you click the "Start Exam" button.</span>
                            </li>
                            <li class="mb-3 d-flex">
                                <i class="bi bi-check-circle-fill text-success me-3 mt-1"></i>
                                <span>The exam will be automatically submitted when the time runs out.</span>
                            </li>
                            <li class="mb-3 d-flex">
                                <i class="bi bi-check-circle-fill text-success me-3 mt-1"></i>
                                <span>Make sure you have a stable internet connection.</span>
                            </li>
                        </ul>
                    </div>

                    <div class="bg-warning bg-opacity-10 border border-warning border-opacity-25 rounded-4 p-4 mb-5">
                        <div class="d-flex">
                            <i class="bi bi-exclamation-triangle-fill text-warning fs-3 me-3 mt-1"></i>
                            <div>
                                <h6 class="fw-bold">Important Note</h6>
                                <p class="mb-0 small text-muted">Once started, the exam cannot be paused. Please ensure you are ready before proceeding.</p>
                            </div>
                        </div>
                    </div>

                    <div class="text-center">
                        <a href="{{ route('developer.exam') }}" class="btn btn-primary btn-lg shadow px-5 py-3 fw-bold">
                            I am Ready, Start Exam <i class="bi bi-arrow-right ms-2"></i>
                        </a>
                        <div class="mt-4">
                            <a href="{{ route('developer.dashboard') }}" class="text-muted text-decoration-none small fw-medium">
                                <i class="bi bi-arrow-left me-1"></i> Back to Dashboard
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

@endsection