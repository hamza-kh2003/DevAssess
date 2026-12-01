@extends('layouts.developer.master')

@section('content')
<main class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-7">
                <div class="card p-5 border-0 shadow-lg text-center rounded-5 overflow-hidden">
                    <!-- Top Gradient Stripe -->
                    <div class="position-absolute top-0 start-0 w-100 bg-success" style="height: 8px;"></div>
                    
                    <div class="bg-success bg-opacity-10 p-4 rounded-circle d-inline-block mb-4 mt-2">
                        <i class="bi bi-award text-success fs-1"></i>
                    </div>
                    
                    <h1 class="fw-bold mb-2">Congratulations! 🎉</h1>
                    <p class="text-muted fs-5 mb-5">You have successfully completed the <strong>React.js Advanced Patterns</strong> exam.</p>
                    
                    <!-- Score Circle -->
                    <div class="mb-5">
                        <div class="position-relative d-inline-block">
                            <svg class="progress-ring" width="180" height="180">
                                <circle class="progress-ring__circle--bg" stroke="#f1f5f9" stroke-width="12" fill="transparent" r="80" cx="90" cy="90"/>
                                <circle class="progress-ring__circle" stroke="#10b981" stroke-width="12" stroke-linecap="round" fill="transparent" r="80" cx="90" cy="90" 
                                    style="stroke-dasharray: 502.65; stroke-dashoffset: 60;"/> <!-- 88% visual approx -->
                            </svg>
                            <div class="position-absolute top-50 start-50 translate-middle text-center">
                                <h1 class="fw-bold text-success mb-0" style="font-size: 3rem;">88%</h1>
                                <span class="text-muted fw-medium">Score</span>
                            </div>
                        </div>
                    </div>

                    <!-- Statistics Grid -->
                    <div class="row g-3 mb-5">
                        <div class="col-6 col-sm-3">
                            <div class="p-3 bg-light rounded-4">
                                <p class="text-muted small fw-bold text-uppercase mb-1">Total</p>
                                <h5 class="fw-bold mb-0">30</h5>
                            </div>
                        </div>
                        <div class="col-6 col-sm-3">
                            <div class="p-3 bg-light rounded-4">
                                <p class="text-muted small fw-bold text-uppercase mb-1">Correct</p>
                                <h5 class="fw-bold mb-0 text-success">26</h5>
                            </div>
                        </div>
                        <div class="col-6 col-sm-3">
                            <div class="p-3 bg-light rounded-4">
                                <p class="text-muted small fw-bold text-uppercase mb-1">Wrong</p>
                                <h5 class="fw-bold mb-0 text-danger">4</h5>
                            </div>
                        </div>
                        <div class="col-6 col-sm-3">
                            <div class="p-3 bg-light rounded-4">
                                <p class="text-muted small fw-bold text-uppercase mb-1">Time</p>
                                <h5 class="fw-bold mb-0">32m</h5>
                            </div>
                        </div>
                    </div>

                    <div class="bg-success bg-opacity-10 py-3 rounded-4 mb-5">
                        <span class="text-success fw-bold fs-5"><i class="bi bi-patch-check-fill me-2"></i> Status: PASSED</span>
                    </div>

                    <div class="d-grid gap-3 d-sm-flex justify-content-center">
                        <a href="my-exams.html" class="btn btn-primary btn-lg px-5 py-3 rounded-3 shadow-sm fw-bold">
                            View My History <i class="bi bi-arrow-right ms-2"></i>
                        </a>
                        <a href="available-exams.html" class="btn btn-light btn-lg px-5 py-3 rounded-3 fw-bold border">
                            Take Another Exam
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </main>
    @endsection