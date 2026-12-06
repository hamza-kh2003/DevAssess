@extends('layouts.admin.master')

@section('content')
<main class="main-wrapper">
    <!-- Header -->
    @include('layouts.admin.navbar')

    <!-- Page Header -->
    <div class="mb-4">
        <h5 class="fw-bold mb-0">Dashboard Overview</h5>
    </div>

    <!-- Stats Grid -->
    <div class="row g-4 mb-5">
        <div class="col-md-3">
            <div class="card p-4 h-100">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <p class="text-muted small fw-bold text-uppercase mb-1">Total Developers</p>
                        <h3 class="fw-bold mb-0">{{ number_format($totalDevelopers) }}</h3>
                    </div>
                    <div class="stat-card-icon bg-primary bg-opacity-10 text-primary">
                        <i class="bi bi-people fs-4"></i>
                    </div>
                </div>
                <span class="text-muted small fw-medium">Registered accounts</span>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card p-4 h-100">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <p class="text-muted small fw-bold text-uppercase mb-1">Active Exams</p>
                        <h3 class="fw-bold mb-0">{{ number_format($activeExams) }}</h3>
                    </div>
                    <div class="stat-card-icon bg-success bg-opacity-10 text-success">
                        <i class="bi bi-journal-check fs-4"></i>
                    </div>
                </div>
                <span class="text-muted small fw-medium">Available assessments</span>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card p-4 h-100">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <p class="text-muted small fw-bold text-uppercase mb-1">Total Fields</p>
                        <h3 class="fw-bold mb-0">{{ number_format($totalFields) }}</h3>
                    </div>
                    <div class="stat-card-icon bg-warning bg-opacity-10 text-warning">
                        <i class="bi bi-layers fs-4"></i>
                    </div>
                </div>
                <span class="text-muted small fw-medium">Categories managed</span>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card p-4 h-100">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <p class="text-muted small fw-bold text-uppercase mb-1">Avg Score</p>
                        <h3 class="fw-bold mb-0">{{ $avgSuccessRate }}%</h3>
                    </div>
                    <div class="stat-card-icon bg-info bg-opacity-10 text-info">
                        <i class="bi bi-graph-up fs-4"></i>
                    </div>
                </div>
                <span class="text-muted small fw-medium">Across exam attempts</span>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Growth Chart -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm p-4 mb-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-bold mb-0">Developer Activity Growth</h5>
                    <span class="small text-muted bg-light px-3 py-1 rounded-2">Last 7 Days</span>
                </div>
                <div style="height: 320px;">
                    <canvas id="growthChart"></canvas>
                </div>
            </div>

            <div class="card border-0 shadow-sm overflow-hidden">
                <div class="card-header bg-white py-3 border-0 d-flex justify-content-between align-items-center px-4 pt-4">
                    <h5 class="fw-bold mb-0">Recent Results</h5>
                    <a href="{{ route('admin.developer-results') }}" class="btn btn-primary btn-sm rounded-3 shadow-none">View All</a>
                </div>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4 py-3">Developer Name</th>
                                <th class="py-3">Exam / Field</th>
                                <th class="py-3">Score</th>
                                <th class="py-3">Tota_Mark</th>
                                <th class="py-3">Score</th>
                                <th class="py-3 pe-4 text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($recentResults as $result)
                                @php
                                    $devName = $result->user->name ?? 'Developer';
                                    $examLabel = $result->exam->title ?? ($result->exam->field->name ?? 'Assessment');
                                    $examScore = $result->score ?? 0;
                                    $examTotal=$result->total_marks ?? 0;
                                    $percentage = (int) round((float) $result->percentage);
                                    $passed = (bool) $result->passed;
                                @endphp
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center">
                                            <img src="https://ui-avatars.com/api/?name={{ urlencode($devName) }}&background=random"
                                                 class="rounded-circle me-3" width="32" height="32" alt="{{ $devName }}">
                                            <span class="fw-semibold">{{ $devName }}</span>
                                        </div>
                                    </td>
                                    <td>{{ $examLabel }}</td>
                                    <td>{{ $examScore }}</td>
                                    <td>{{ $examTotal }}</td>
                                     
                                    <td>
                                        <span class="fw-bold {{ $passed ? 'text-success' : 'text-danger' }}">
                                            {{ $percentage }}%
                                        </span>
                                    </td>
                                    <td class="text-end pe-4">
                                        <a href="{{ route('admin.developer-results') }}"
                                           class="btn btn-light btn-sm border fw-bold rounded-2 px-3 py-2 shadow-xs">
                                            Details
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-muted">
                                        No exam results recorded yet.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Quick Create & Outcomes -->
        <div class="col-lg-4">
            <div class="card border-0 mb-4 bg-primary text-white p-5 shadow-sm position-relative overflow-hidden">
                <h4 class="fw-bold mb-3">Create New Exam</h4>
                <p class="text-white text-opacity-75 mb-5">Launch a new technical assessment to test developers today.</p>
                <div class="mt-auto">
                    <a href="{{ route('admin.exams.create') }}" class="btn btn-light btn-lg w-100 py-3 fw-bold rounded-3 shadow-sm text-primary">
                        <i class="bi bi-plus-lg me-2"></i> Start Creation
                    </a>
                </div>
                <img src="https://img.icons8.com/clouds/200/code.png"
                     class="position-absolute bottom-0 end-0 opacity-25 translate-middle-x"
                     width="120" alt="Create exam">
            </div>

            <div class="card border-0 shadow-sm p-4">
                <h5 class="fw-bold mb-4">Exam Outcomes</h5>
                <div style="height: 280px;">
                    <canvas id="outcomeChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection

@section('js')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const growthLabels = @json($growthLabels);
    const growthCounts = @json($growthCounts);
    const passedCount = @json($passedCount);
    const failedCount = @json($failedCount);
    const hasAttempts = (passedCount + failedCount) > 0;

    const ctxGrowth = document.getElementById('growthChart').getContext('2d');
    new Chart(ctxGrowth, {
        type: 'line',
        data: {
            labels: growthLabels,
            datasets: [{
                label: 'New Registrations',
                data: growthCounts,
                borderColor: '#0ea5e9',
                backgroundColor: 'rgba(14, 165, 233, 0.1)',
                fill: true,
                tension: 0.4,
                borderWidth: 3,
                pointRadius: 4,
                pointBackgroundColor: '#fff',
                pointBorderColor: '#0ea5e9'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { precision: 0 },
                    grid: { borderDash: [5, 5], color: '#e2e8f0' }
                },
                x: { grid: { display: false } }
            }
        }
    });

    const ctxOutcome = document.getElementById('outcomeChart').getContext('2d');
    new Chart(ctxOutcome, {
        type: 'doughnut',
        data: {
            labels: hasAttempts ? ['Passed', 'Failed'] : ['No Attempts Yet'],
            datasets: [{
                data: hasAttempts ? [passedCount, failedCount] : [1],
                backgroundColor: hasAttempts ? ['#10b981', '#ef4444'] : ['#e2e8f0'],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'bottom', labels: { usePointStyle: true, padding: 20 } }
            },
            cutout: '70%'
        }
    });
</script>
@endsection