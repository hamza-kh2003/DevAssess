@extends('layouts.developer.master')

@section('content')
    <!-- Main Content -->
    <main class="container py-5">
        <div class="row align-items-center mb-5">
            <div class="col-lg-7">
                <h2 class="fw-bold mb-1">Welcome back, John! 👋</h2>
                <p class="text-muted fs-5 mb-0">Ready to showcase your coding skills today?</p>
            </div>
            <div class="col-lg-5 text-lg-end mt-4 mt-lg-0">
                <a href="{{ route('developer.exams') }}" class="btn btn-primary btn-lg shadow-sm">
                    <i class="bi bi-plus-lg me-2"></i> Take New Exam
                </a>
            </div>
        </div>

        <!-- Quick Stats Cards -->
        <div class="row g-4 mb-5">
            <div class="col-md-4">
                <div class="card p-4 border-0 shadow-sm h-100">
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-primary bg-opacity-10 p-3 rounded-3 me-3">
                            <i class="bi bi-journal-check text-primary fs-3"></i>
                        </div>
                        <div>
                            <h6 class="text-muted mb-1 text-uppercase small ls-wide fw-bold">Exams Taken</h6>
                            <h3 class="fw-bold mb-0">12</h3>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-4 border-0 shadow-sm h-100">
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-success bg-opacity-10 p-3 rounded-3 me-3">
                            <i class="bi bi-trophy text-success fs-3"></i>
                        </div>
                        <div>
                            <h6 class="text-muted mb-1 text-uppercase small ls-wide fw-bold">Average Score</h6>
                            <h3 class="fw-bold mb-0">85%</h3>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-4 border-0 shadow-sm h-100">
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-info bg-opacity-10 p-3 rounded-3 me-3">
                            <i class="bi bi-clock-history text-info fs-3"></i>
                        </div>
                        <div>
                            <h6 class="text-muted mb-1 text-uppercase small ls-wide fw-bold">Hours Spent</h6>
                            <h3 class="fw-bold mb-0">24.5h</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Activity Section -->
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm overflow-hidden">
                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-0 px-4">
                        <h5 class="fw-bold mb-0">Recent Exams</h5>
                        <a href="{{route('developer.exams-history')}}" class="text-primary text-decoration-none small fw-bold">View History</a>
                    </div>
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="bg-light bg-opacity-50">
                                <tr>
                                    <th class="ps-4 border-0 py-3">Exam Title</th>
                                    <th class="border-0 py-3">Field</th>
                                    <th class="border-0 py-3">Score</th>
                                    <th class="border-0 py-3">Status</th>
                                    <th class="border-0 py-3 pe-4 text-end">Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="ps-4 py-3 fw-medium">Frontend React Intermediate</td>
                                    <td>Frontend</td>
                                    <td><span class="fw-bold">92%</span></td>
                                    <td><span class="badge bg-success-subtle text-success px-2 py-1">Passed</span></td>
                                    <td class="text-end pe-4 text-muted">Oct 12, 2023</td>
                                </tr>
                                <tr>
                                    <td class="ps-4 py-3 fw-medium">Backend Laravel Basics</td>
                                    <td>Backend</td>
                                    <td><span class="fw-bold">78%</span></td>
                                    <td><span class="badge bg-success-subtle text-success px-2 py-1">Passed</span></td>
                                    <td class="text-end pe-4 text-muted">Oct 10, 2023</td>
                                </tr>
                                <tr>
                                    <td class="ps-4 py-3 fw-medium">Python for Data Science</td>
                                    <td>Data Science</td>
                                    <td><span class="fw-bold">45%</span></td>
                                    <td><span class="badge bg-danger-subtle text-danger px-2 py-1">Failed</span></td>
                                    <td class="text-end pe-4 text-muted">Oct 08, 2023</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm h-100 p-4">
                    <h5 class="fw-bold mb-4">Recommended for You</h5>
                    <div class="mb-4 d-flex align-items-start card-hover bg-light p-3 rounded-4 cursor-pointer">
                        <div class="bg-white p-2 rounded-3 shadow-sm me-3">
                            <i class="bi bi-braces text-primary"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">Advanced Node.js</h6>
                            <p class="small text-muted mb-2">Master asynchronous patterns and streams.</p>
                            <span class="badge bg-white text-dark border-0 shadow-xs px-2 py-1 small fw-medium">30 mins</span>
                        </div>
                    </div>
                    <div class="d-flex align-items-start card-hover bg-light p-3 rounded-4 cursor-pointer">
                        <div class="bg-white p-2 rounded-3 shadow-sm me-3">
                            <i class="bi bi-shield-lock text-primary"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">Web Security OWASP</h6>
                            <p class="small text-muted mb-2">Learn about XSS, SQLi and more.</p>
                            <span class="badge bg-white text-dark border-0 shadow-xs px-2 py-1 small fw-medium">45 mins</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection

