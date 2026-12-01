@extends('layouts.admin.master')

@section('content')
 <main class="main-wrapper">
        <!-- Header -->
        @include('layouts.admin.navbar')

        <!-- Page Actions Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="fw-bold mb-0">Exams Management</h5>
            <a href="{{ route('admin.create-exam') }}" class="btn btn-primary fw-bold px-4 rounded-3 shadow-none">
                <i class="bi bi-plus-lg me-2"></i> Create New Exam
            </a>
        </div>

        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4 border-0 py-3">Exam Title</th>
                            <th class="border-0 py-3">Field</th>
                            <th class="border-0 py-3">Duration</th>
                            <th class="border-0 py-3">Total Marks</th>
                            <th class="border-0 py-3">Questions</th>
                            <th class="border-0 py-3">Status</th>
                            <th class="border-0 py-3 pe-4 text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="ps-4 py-4 fw-bold text-dark">React.js Advanced Patterns</td>
                            <td><span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill fw-bold">Frontend</span></td>
                            <td class="text-muted small fw-bold">60 Mins</td>
                            <td class="text-muted small fw-bold">100 Pts</td>
                            <td><span class="fw-medium">30 MCQ</span></td>
                            <td>
                                <div class="d-flex align-items-center bg-light border rounded-pill p-1" style="width: fit-content;">
                                    <button class="btn btn-sm px-3 rounded-pill fw-bold border-0 shadow-none btn-success">
                                        Active
                                    </button>
                                    <button class="btn btn-sm px-3 rounded-pill fw-bold border-0 shadow-none text-muted">
                                        Off
                                    </button>
                                </div>
                            </td>
                            <td class="text-end pe-4">
                                <a href="create-exam.html" class="btn btn-light btn-sm border fw-bold rounded-2 px-3 py-2 me-1 shadow-xs"><i class="bi bi-pencil"></i></a>
                                <button class="btn btn-light btn-sm border text-danger fw-bold rounded-2 px-3 py-2 shadow-xs" onclick="confirmDeleteExam('React.js Advanced Patterns')"><i class="bi bi-trash"></i></button>
                            </td>
                        </tr>
                        <tr>
                            <td class="ps-4 py-4 fw-bold text-dark">Laravel Service Container</td>
                            <td><span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill fw-bold">Backend</span></td>
                            <td class="text-muted small fw-bold">45 Mins</td>
                            <td class="text-muted small fw-bold">75 Pts</td>
                            <td><span class="fw-medium">25 MCQ</span></td>
                            <td>
                                <div class="d-flex align-items-center bg-light border rounded-pill p-1" style="width: fit-content;">
                                    <button class="btn btn-sm px-3 rounded-pill fw-bold border-0 shadow-none text-muted">
                                        Active
                                    </button>
                                    <button class="btn btn-sm px-3 rounded-pill fw-bold border-0 shadow-none btn-secondary bg-opacity-50">
                                        Off
                                    </button>
                                </div>
                            </td>
                            <td class="text-end pe-4">
                                <a href="create-exam.html" class="btn btn-light btn-sm border fw-bold rounded-2 px-3 py-2 me-1 shadow-xs"><i class="bi bi-pencil"></i></a>
                                <button class="btn btn-light btn-sm border text-danger fw-bold rounded-2 px-3 py-2 shadow-xs" onclick="confirmDeleteExam('Laravel Service Container')"><i class="bi bi-trash"></i></button>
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
                        <li class="page-item active"><a class="page-link border-0 fw-bold rounded-circle mx-1" href="#">2</a></li>
                        <li class="page-item"><a class="page-link border-0 fw-bold" href="#">Next</a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </main>
@endsection

@section('js')
<script>
        function confirmDeleteExam(title) {
            Swal.fire({
                title: 'Are you sure?',
                text: `You are about to delete "${title}". This action will remove all question data!`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Yes, delete exam',
                cancelButtonText: 'Cancel',
                background: '#ffffff',
                color: '#0f172a',
                borderRadius: '16px',
                customClass: {
                    confirmButton: 'btn btn-danger px-4 py-2 border-0 shadow-none',
                    cancelButton: 'btn btn-light px-4 py-2 border-0 shadow-none'
                }
            });
        }
    </script>
@endsection

