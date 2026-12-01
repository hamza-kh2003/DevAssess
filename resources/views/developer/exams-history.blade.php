@extends('layouts.developer.master')



@section('content')
<main class="container py-5">
        <div class="row mb-5">
            <div class="col-lg-6">
                <h2 class="fw-bold mb-2">My Exam History</h2>
                <p class="text-muted">Review your performance over time and see where you excel.</p>
            </div>
            <div class="col-lg-6 text-lg-end pt-3">
                <div class="btn-group shadow-sm p-1 bg-white rounded-3">
                    <button class="btn btn-outline-primary active border-0 px-4 py-2 fw-medium rounded-2">All</button>
                    <button class="btn btn-outline-primary border-0 px-4 py-2 fw-medium rounded-2">Passed</button>
                    <button class="btn btn-outline-primary border-0 px-4 py-2 fw-medium rounded-2">Failed</button>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="bg-light border-0">
                        <tr>
                            <th class="ps-4 border-0 py-3 text-uppercase small ls-wide fw-bold text-muted">Exam Title</th>
                            <th class="border-0 py-3 text-uppercase small ls-wide fw-bold text-muted">Field</th>
                            <th class="border-0 py-3 text-uppercase small ls-wide fw-bold text-muted">Score</th>
                            <th class="border-0 py-3 text-uppercase small ls-wide fw-bold text-muted">Date</th>
                            <th class="border-0 py-3 text-uppercase small ls-wide fw-bold text-muted">Status</th>
                            <th class="border-0 py-3 pe-4 text-end text-uppercase small ls-wide fw-bold text-muted">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="ps-4 py-4 fw-bold">React.js Advanced Patterns</td>
                            <td><span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill fw-bold">Frontend</span></td>
                            <td class="fw-bold fs-5">88%</td>
                            <td class="text-muted fw-medium">Oct 12, 2023</td>
                            <td><span class="badge bg-success-subtle text-success border border-success border-opacity-25 px-3 py-2 rounded-pill fw-bold">Passed</span></td>
                            <td class="text-end pe-4">
                                <a href="{{route('developer.result')}}" class="btn btn-light btn-sm border fw-bold rounded-2 px-3 py-2">View Results</a>
                            </td>
                        </tr>
                        <tr>
                            <td class="ps-4 py-4 fw-bold">Backend Laravel Basics</td>
                            <td><span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill fw-bold">Backend</span></td>
                            <td class="fw-bold fs-5">78%</td>
                            <td class="text-muted fw-medium">Oct 10, 2023</td>
                            <td><span class="badge bg-success-subtle text-success border border-success border-opacity-25 px-3 py-2 rounded-pill fw-bold">Passed</span></td>
                            <td class="text-end pe-4">
                                <a href="{{route('developer.result')}}" class="btn btn-light btn-sm border fw-bold rounded-2 px-3 py-2">View Results</a>
                            </td>
                        </tr>
                        <tr>
                            <td class="ps-4 py-4 fw-bold">Python for Data Science</td>
                            <td><span class="badge bg-warning bg-opacity-10 text-warning px-3 py-2 rounded-pill fw-bold">Data Science</span></td>
                            <td class="fw-bold fs-5">45%</td>
                            <td class="text-muted fw-medium">Oct 08, 2023</td>
                            <td><span class="badge bg-danger-subtle text-danger border border-danger border-opacity-25 px-3 py-2 rounded-pill fw-bold">Failed</span></td>
                            <td class="text-end pe-4">
                                <a href="{{route('developer.result')}}" class="btn btn-light btn-sm border fw-bold rounded-2 px-3 py-2">View Results</a>
                            </td>
                        </tr>
                        <tr>
                            <td class="ps-4 py-4 fw-bold">SQL Deep Dive</td>
                            <td><span class="badge bg-info bg-opacity-10 text-info px-3 py-2 rounded-pill fw-bold">Database</span></td>
                            <td class="fw-bold fs-5">62%</td>
                            <td class="text-muted fw-medium">Oct 05, 2023</td>
                            <td><span class="badge bg-danger-subtle text-danger border border-danger border-opacity-25 px-3 py-2 rounded-pill fw-bold">Failed</span></td>
                            <td class="text-end pe-4">
                                <a href="{{route('developer.result')}}" class="btn btn-light btn-sm border fw-bold rounded-2 px-3 py-2">View Results</a>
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
                        <li class="page-item"><a class="page-link border-0 fw-bold rounded-circle mx-1" href="#">2</a></li>
                        <li class="page-item"><a class="page-link border-0 fw-bold" href="#">Next</a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </main>
@endsection