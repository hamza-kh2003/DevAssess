@extends('layouts.admin.master')

@section('content')
 <main class="main-wrapper">
        <!-- Header -->
        @include('layouts.admin.navbar')

        <!-- Page Header -->
        <div class="mb-4">
            <h5 class="fw-bold mb-0">Fields Management</h5>
        </div>

        <div class="row g-4">
            <!-- Add New Field Form -->
            <div class="col-lg-4">
                <div class="card p-5 border-0 shadow-sm rounded-4">
                    <h5 class="fw-bold mb-4">Add New Field</h5>
                    <form action="#" method="POST">
                        <div class="mb-4">
                            <label for="fieldName" class="form-label fw-medium">Field Name</label>
                            <input type="text" class="form-control py-3 rounded-3" id="fieldName" placeholder="e.g. Fullstack Development" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 py-3 fw-bold rounded-3 shadow-none">
                            <i class="bi bi-plus-lg me-2"></i> Create Field
                        </button>
                    </form>
                </div>
            </div>

            <!-- Fields List Table -->
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4 border-0 py-3">Field Name</th>
                                    <th class="border-0 py-3">Active Exams</th>
                                    <th class="border-0 py-3 pe-4 text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="ps-4 py-4 fw-bold">Frontend Development</td>
                                    <td><span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill fw-bold">12 Exams</span></td>
                                    <td class="text-end pe-4">
                                        <button class="btn btn-light btn-sm border text-danger fw-bold rounded-2 px-3 py-2 shadow-xs" onclick="confirmDeleteField('Frontend Development')"><i class="bi bi-trash"></i> Delete</button>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="ps-4 py-4 fw-bold">Backend Development</td>
                                    <td><span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill fw-bold">18 Exams</span></td>
                                    <td class="text-end pe-4">
                                        <button class="btn btn-light btn-sm border text-danger fw-bold rounded-2 px-3 py-2 shadow-xs" onclick="confirmDeleteField('Backend Development')"><i class="bi bi-trash"></i> Delete</button>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="ps-4 py-4 fw-bold">Data Science</td>
                                    <td><span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill fw-bold">5 Exams</span></td>
                                    <td class="text-end pe-4">
                                        <button class="btn btn-light btn-sm border text-danger fw-bold rounded-2 px-3 py-2 shadow-xs" onclick="confirmDeleteField('Data Science')"><i class="bi bi-trash"></i> Delete</button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection

@section('js')
<script>
        function confirmDeleteField(name) {
            Swal.fire({
                title: 'Are you sure?',
                text: `You are about to delete the "${name}" field. All associated exams will be affected!`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Yes, delete field',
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

