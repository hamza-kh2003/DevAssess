@extends('layouts.admin.master')

@section('content')
 <main class="main-wrapper">
        <!-- Header -->
     @include('layouts.admin.navbar')


        <!-- Page Header -->
        <div class="mb-4">
            <h5 class="fw-bold mb-0">Admin Profile Settings</h5>
        </div>

        <div class="row g-4 mt-4 justify-content-center">
            <div class="col-lg-10 col-xl-8">
                <!-- Card 1: Basic Information -->
                <div class="card p-5 border-0 shadow-sm rounded-4 mb-4">
                    <form action="#" method="POST">
                        <div class="row g-4">
                            <div class="col-12 text-center mb-4 pb-2">
                                <div class="position-relative d-inline-block">
                                    <img src="https://ui-avatars.com/api/?name=Admin&background=0ea5e9&color=fff&size=100" class="rounded-circle border-4 border-white shadow-sm" alt="Admin PFP">
                                    <label for="admin-pfp" class="position-absolute bottom-0 end-0 bg-primary text-white p-2 rounded-circle cursor-pointer shadow-sm border border-2 border-white">
                                        <i class="bi bi-camera-fill"></i>
                                    </label>
                                    <input type="file" id="admin-pfp" class="d-none">
                                </div>
                                <h5 class="fw-bold mt-3 mb-0">Super Admin</h5>
                                <p class="text-muted small mb-0">Manage your personal details</p>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-medium">Full Name</label>
                                <input type="text" class="form-control py-3" value="Super Admin">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-medium">Email Address</label>
                                <input type="email" class="form-control py-3" value="admin@devassess.com" readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-medium">Phone Number</label>
                                <input type="tel" class="form-control py-3" value="+962 79 123 4567">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-medium">Role</label>
                                <input type="text" class="form-control py-3 bg-light" value="System Administrator" readonly>
                            </div>

                            <div class="col-12 pt-3 text-end">
                                <button type="submit" class="btn btn-primary px-5 py-2 fw-bold rounded-3 shadow-none">
                                    Save Basic Changes <i class="bi bi-person-check ms-2"></i>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Card 2: Security & Password -->
                <div class="card p-5 border-0 shadow-sm rounded-4 mb-4">
                    <h5 class="fw-bold mb-4">Security & Password</h5>
                    <form action="#" method="POST">
                        <div class="row g-4">
                            <div class="col-md-4">
                                <label class="form-label fw-medium">Current Password</label>
                                <input type="password" class="form-control py-3" placeholder="••••••••">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-medium">New Password</label>
                                <input type="password" class="form-control py-3" placeholder="••••••••">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-medium">Confirm Password</label>
                                <input type="password" class="form-control py-3" placeholder="••••••••">
                            </div>

                            <div class="col-12 pt-1 text-end">
                                <button type="submit" class="btn btn-outline-primary px-5 py-2 fw-bold rounded-3 shadow-none">
                                    Update Password <i class="bi bi-shield-lock ms-2"></i>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Danger Zone (Separate at Bottom) -->
                <div class="alert bg-danger bg-opacity-10 border-0 d-flex justify-content-between align-items-center p-4 rounded-4 shadow-sm">
                    <div>
                        <h6 class="text-danger fw-bold mb-1">Danger Zone</h6>
                        <p class="small text-muted mb-0">Permanently remove your administrative account and access.</p>
                    </div>
                    <button type="button" class="btn btn-danger px-4 py-2 fw-bold rounded-3" onclick="confirmDelete()">
                        Delete Account
                    </button>
                </div>
            </div>
        </div>
    </main>
@endsection

@section('js')
<script>
        function confirmDelete() {
            Swal.fire({
                title: 'Are you sure?',
                text: "Your account will be permanently deleted and cannot be recovered!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Yes, delete it!',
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

