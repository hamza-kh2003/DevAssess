@extends('layouts.admin.master')

@section('content')
 <main class="main-wrapper">
        <!-- Header -->
                @include('layouts.admin.navbar')


        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="fw-bold mb-0">Developer Exam Results</h5>
            <button class="btn btn-outline-primary fw-bold px-4 rounded-3 shadow-none btn-sm">
                <i class="bi bi-download me-2"></i> Export CSV
            </button>
        </div>

        <!-- Filters Section -->
        <div class="card border-0 shadow-sm rounded-4 mb-4 mt-4 p-4">
            <form class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label fw-medium small text-muted">Search by Developer</label>
                    <input type="text" class="form-control" placeholder="Name or Email...">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-medium small text-muted">Filter by Field</label>
                    <select class="form-select">
                        <option value="">All Fields</option>
                        <option value="frontend">Frontend</option>
                        <option value="backend">Backend</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-medium small text-muted">Filter by Level</label>
                    <select class="form-select">
                        <option value="">All Levels</option>
                        <option value="beginner">Beginner</option>
                        <option value="intermediate">Intermediate</option>
                        <option value="advanced">Advanced</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100 fw-bold">Apply</button>
                </div>
            </form>
        </div>

        <!-- Results Table -->
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4 border-0 py-3">Developer Name</th>
                            <th class="border-0 py-3">Field</th>
                            <th class="border-0 py-3">Level</th>
                            <th class="border-0 py-3">Score</th>
                            <th class="border-0 py-3">Date</th>
                            <th class="border-0 py-3 pe-4 text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="ps-4 py-4 fw-bold text-dark">Ali Ahmed</td>
                            <td>Frontend</td>
                            <td><span class="badge bg-secondary-subtle text-secondary px-3 py-2 rounded-pill fw-medium">Intermediate</span></td>
                            <td class="fw-bold text-success">92%</td>
                            <td class="text-muted small">Oct 12, 2023</td>
                            <td class="text-end pe-4">
                                <button class="btn btn-light btn-sm border fw-bold rounded-2 px-3 py-2 shadow-xs" onclick="alert('Reviewing Ali Ahmeds exam...')">Review Exam</button>
                            </td>
                        </tr>
                        <tr>
                            <td class="ps-4 py-4 fw-bold text-dark">Sara Khan</td>
                            <td>Backend</td>
                            <td><span class="badge bg-danger-subtle text-danger px-3 py-2 rounded-pill fw-medium">Advanced</span></td>
                            <td class="fw-bold text-danger">45%</td>
                            <td class="text-muted small">Oct 11, 2023</td>
                            <td class="text-end pe-4">
                                <button class="btn btn-light btn-sm border fw-bold rounded-2 px-3 py-2 shadow-xs" onclick="alert('Reviewing Sara Khans exam...')">Review Exam</button>
                            </td>
                        </tr>
                        <tr>
                            <td class="ps-4 py-4 fw-bold text-dark">John Smith</td>
                            <td>Fullstack</td>
                            <td><span class="badge bg-info-subtle text-info px-3 py-2 rounded-pill fw-medium">Beginner</span></td>
                            <td class="fw-bold text-success">85%</td>
                            <td class="text-muted small">Oct 10, 2023</td>
                            <td class="text-end pe-4">
                                <button class="btn btn-light btn-sm border fw-bold rounded-2 px-3 py-2 shadow-xs" onclick="alert('Reviewing John Smiths exam...')">Review Exam</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="card-footer bg-white border-0 py-4 text-center">
                <nav>
                    <ul class="pagination justify-content-center mb-0">
                        <li class="page-item disabled"><a class="page-link border-0 fw-bold" href="#">Prev</a></li>
                        <li class="page-item active"><a class="page-link border-0 fw-bold rounded-circle mx-1" href="#">1</a></li>
                        <li class="page-item"><a class="page-link border-0 fw-bold" href="#">Next</a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </main>
@endsection



