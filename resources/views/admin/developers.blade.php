@extends('layouts.admin.master')

@section('content')
 <main class="main-wrapper">
        <!-- Header -->
                @include('layouts.admin.navbar')

        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="fw-bold mb-0">Registered Developers</h5>
            <div class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill fw-bold">
                Total: 1,248 Users
            </div>
        </div>

        <!-- Search Section -->
        <div class="row g-4 mb-4 mt-4">
            <div class="col-md-6 col-lg-5">
                <div class="card border-0 shadow-sm rounded-4 p-4">
                    <form action="#" method="GET">
                        <div class="input-group">
                            <button type="submit" class="input-group-text bg-light border-0 text-primary cursor-pointer hover-opacity-75 transition-all">
                                <i class="bi bi-search"></i>
                            </button>
                            <input type="text" class="form-control bg-light border-0 py-2 ps-0 shadow-none" placeholder="Search developers...">
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Developers List Table -->
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4 border-0 py-3">User</th>
                            <th class="border-0 py-3">Contact</th>
                            <th class="border-0 py-3">Exams Taken</th>
                            <th class="border-0 py-3">Join Date</th>
                            <th class="border-0 py-3 pe-4 text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="ps-4 py-4">
                                <div class="d-flex align-items-center">
                                    <img src="https://ui-avatars.com/api/?name=Ali+Ahmed&background=random" class="rounded-circle me-3" width="40" height="40">
                                    <div>
                                        <div class="fw-bold text-dark">Ali Ahmed</div>
                                        <div class="text-muted small">ID: #DEV-1024</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="small fw-medium">ali.a@example.com</div>
                                <div class="text-muted small">+962 79 123 4567</div>
                            </td>
                            <td><span class="badge bg-light text-dark border px-3 py-2 rounded-pill fw-bold">12 Exams</span></td>
                            <td class="text-muted small">Oct 12, 2023</td>
                            <td class="text-end pe-4">
                                <button class="btn btn-light btn-sm border text-danger fw-bold rounded-2 px-3 py-2 shadow-xs" onclick="confirmDeleteDev('Ali Ahmed')"><i class="bi bi-trash me-1"></i> Delete</button>
                            </td>
                        </tr>
                        <tr>
                            <td class="ps-4 py-4">
                                <div class="d-flex align-items-center">
                                    <img src="https://ui-avatars.com/api/?name=Sara+Khan&background=random" class="rounded-circle me-3" width="40" height="40">
                                    <div>
                                        <div class="fw-bold text-dark">Sara Khan</div>
                                        <div class="text-muted small">ID: #DEV-1025</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="small fw-medium">sara.k@example.com</div>
                                <div class="text-muted small">+962 78 987 6543</div>
                            </td>
                            <td><span class="badge bg-light text-dark border px-3 py-2 rounded-pill fw-bold">8 Exams</span></td>
                            <td class="text-muted small">Oct 11, 2023</td>
                            <td class="text-end pe-4">
                                <button class="btn btn-light btn-sm border text-danger fw-bold rounded-2 px-3 py-2 shadow-xs" onclick="confirmDeleteDev('Sara Khan')"><i class="bi bi-trash me-1"></i> Delete</button>
                            </td>
                        </tr>
                        <tr>
                            <td class="ps-4 py-4">
                                <div class="d-flex align-items-center">
                                    <img src="https://ui-avatars.com/api/?name=John+Smith&background=random" class="rounded-circle me-3" width="40" height="40">
                                    <div>
                                        <div class="fw-bold text-dark">John Smith</div>
                                        <div class="text-muted small">ID: #DEV-1026</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="small fw-medium">john.s@example.com</div>
                                <div class="text-muted small">+1 555 123 4567</div>
                            </td>
                            <td><span class="badge bg-light text-dark border px-3 py-2 rounded-pill fw-bold">15 Exams</span></td>
                            <td class="text-muted small">Oct 10, 2023</td>
                            <td class="text-end pe-4">
                                <button class="btn btn-light btn-sm border text-danger fw-bold rounded-2 px-3 py-2 shadow-xs" onclick="confirmDeleteDev('John Smith')"><i class="bi bi-trash me-1"></i> Delete</button>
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

@section('js')
<script>
        function confirmDeleteDev(name) {
            Swal.fire({
                title: 'Are you sure?',
                text: `You are about to delete developer: ${name}. This action cannot be undone!`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Yes, delete developer',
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

