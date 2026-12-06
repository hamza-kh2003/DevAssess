@extends('layouts.developer.master')

@php
    $passed = (bool) $attempt->passed;
    $color = $passed ? 'success' : 'danger';
    $strokeColor = $passed ? '#10b981' : '#ef4444';

    $percentage = (float) $attempt->percentage;
    $percentageText = rtrim(rtrim(number_format($percentage, 2), '0'), '.'); // 88 / 66.67

    // Score circle: full circle = 502.65 (2 * pi * 80)
    $circumference = 502.65;
    $offset = $circumference * (1 - min(100, max(0, $percentage)) / 100);

    $examTitle = $exam->title ?? 'this';
@endphp

@section('content')
<main class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-7">
                <div class="card p-5 border-0 shadow-lg text-center rounded-5 overflow-hidden">
                    <!-- Top Stripe -->
                    <div class="position-absolute top-0 start-0 w-100 bg-{{ $color }}" style="height: 8px;"></div>

                    <div class="bg-{{ $color }} bg-opacity-10 p-4 rounded-circle d-inline-block mb-4 mt-2">
                        <i class="bi {{ $passed ? 'bi-award' : 'bi-x-octagon' }} text-{{ $color }} fs-1"></i>
                    </div>

                    @if ($passed)
                        <h1 class="fw-bold mb-2">Congratulations! 🎉</h1>
                        <p class="text-muted fs-5 mb-5">You have successfully completed the <strong>{{ $examTitle }}</strong> exam.</p>
                    @elseif ($attempt->status === 'expired')
                        <h1 class="fw-bold mb-2">Time Ran Out</h1>
                        <p class="text-muted fs-5 mb-5">The time for the <strong>{{ $examTitle }}</strong> exam ended before your answers were submitted.</p>
                    @else
                        <h1 class="fw-bold mb-2">Not Passed This Time</h1>
                        <p class="text-muted fs-5 mb-5">You completed the <strong>{{ $examTitle }}</strong> exam. Keep practicing, you can do it!</p>
                    @endif

                    <!-- Score Circle -->
                    <div class="mb-5">
                        <div class="position-relative d-inline-block">
                            <svg class="progress-ring" width="180" height="180" style="transform: rotate(-90deg);">
                                <circle class="progress-ring__circle--bg" stroke="#f1f5f9" stroke-width="12" fill="transparent" r="80" cx="90" cy="90"/>
                                <circle class="progress-ring__circle" stroke="{{ $strokeColor }}" stroke-width="12" stroke-linecap="round" fill="transparent" r="80" cx="90" cy="90"
                                    style="stroke-dasharray: {{ $circumference }}; stroke-dashoffset: {{ $offset }};"/>
                            </svg>
                            <div class="position-absolute top-50 start-50 translate-middle text-center">
                                <h1 class="fw-bold text-{{ $color }} mb-0" style="font-size: 3rem;">{{ $percentageText }}%</h1>
                                <span class="text-muted fw-medium">Score</span>
                            </div>
                        </div>
                        <p class="text-muted small mt-3 mb-0">
                            {{ $attempt->score }} / {{ $attempt->total_marks }} marks · Pass mark {{ $exam->pass_percentage ?? '-' }}%
                        </p>
                    </div>

                    <!-- Statistics Grid -->
                    <div class="row g-3 mb-5">
                        <div class="col-6 col-sm-3">
                            <div class="p-3 bg-light rounded-4 h-100">
                                <p class="text-muted small fw-bold text-uppercase mb-1">Total</p>
                                <h5 class="fw-bold mb-0">{{ $totalQuestions }}</h5>
                            </div>
                        </div>
                        <div class="col-6 col-sm-3">
                            <div class="p-3 bg-light rounded-4 h-100">
                                <p class="text-muted small fw-bold text-uppercase mb-1">Correct</p>
                                <h5 class="fw-bold mb-0 text-success">{{ $correctCount }}</h5>
                            </div>
                        </div>
                        <div class="col-6 col-sm-3">
                            <div class="p-3 bg-light rounded-4 h-100">
                                <p class="text-muted small fw-bold text-uppercase mb-1">Wrong</p>
                                <h5 class="fw-bold mb-0 text-danger">{{ $wrongCount }}</h5>
                                @if ($unansweredCount > 0)
                                    <small class="text-muted">{{ $unansweredCount }} unanswered</small>
                                @endif
                            </div>
                        </div>
                        <div class="col-6 col-sm-3">
                            <div class="p-3 bg-light rounded-4 h-100">
                                <p class="text-muted small fw-bold text-uppercase mb-1">Time</p>
                                <h5 class="fw-bold mb-0">{{ $minutesTaken }}m</h5>
                            </div>
                        </div>
                    </div>

                    <div class="bg-{{ $color }} bg-opacity-10 py-3 rounded-4 mb-5">
                        <span class="text-{{ $color }} fw-bold fs-5">
                            <i class="bi {{ $passed ? 'bi-patch-check-fill' : 'bi-x-circle-fill' }} me-2"></i>
                            Status: {{ $passed ? 'PASSED' : 'FAILED' }}
                        </span>
                    </div>

                    <div class="d-grid gap-3 d-sm-flex justify-content-center">
                        <a href="{{ route('developer.exams-history') }}" class="btn btn-primary btn-lg px-5 py-3 rounded-3 shadow-sm fw-bold">
                            View My History <i class="bi bi-arrow-right ms-2"></i>
                        </a>
                        <a href="{{ route('developer.exams') }}" class="btn btn-light btn-lg px-5 py-3 rounded-3 fw-bold border">
                            Take Another Exam
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection