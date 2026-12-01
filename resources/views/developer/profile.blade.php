@extends('layouts.developer.master')



@section('content')

<main class="container py-5">
        <div class="row align-items-center mb-5">
            <div class="col-lg-12">
                <h2 class="fw-bold mb-1">Account Settings</h2>
                <p class="text-muted">Manage your personal information and security.</p>
            </div>
        </div>

        <div class="row g-4">
            <!-- Profile Info Section -->
            <div class="col-lg-8">
                <div class="card p-5 border-0 shadow-sm rounded-4 mb-4">
                    <h5 class="fw-bold mb-4">Personal Information</h5>
                    <form action="#" method="POST">
                        <div class="row g-4">
                            <div class="col-md-12 text-center mb-4">
                                <div class="position-relative d-inline-block">
                                    <img src="https://ui-avatars.com/api/?name=John+Doe&background=6366f1&color=fff&size=150" class="rounded-circle border-4 border-white shadow-sm" alt="Profile Large">
                                    <label for="pfp-upload" class="position-absolute bottom-0 end-0 bg-primary text-white p-2 rounded-circle cursor-pointer shadow-sm border border-2 border-white">
                                        <i class="bi bi-camera-fill"></i>
                                    </label>
                                    <input type="file" id="pfp-upload" class="d-none">
                                </div>
                                <p class="small text-muted mt-3 mb-0">Drag and drop or click the icon to change your profile picture.</p>
                            </div>
                            
                            <div class="col-md-6">
                                <label for="fullName" class="form-label fw-medium">Full Name</label>
                                <input type="text" class="form-control bg-light border-0 py-3 px-4" id="fullName" value="John Doe">
                            </div>
                            <div class="col-md-6">
                                <label for="emailAddr" class="form-label fw-medium">Email Address</label>
                                <input type="email" class="form-control bg-light border-0 py-3 px-4" id="emailAddr" value="john.doe@example.com" readonly>
                                <div class="form-text text-muted">Email address cannot be changed.</div>
                            </div>
                            <div class="col-md-12">
                                <label for="phoneNo" class="form-label fw-medium">Phone Number</label>
                                <input type="tel" class="form-control bg-light border-0 py-3 px-4" id="phoneNo" value="+1 234 567 890">
                            </div>
                            <div class="col-md-12">
                                <label for="bio" class="form-label fw-medium">Bio (Optional)</label>
                                <textarea class="form-control bg-light border-0 py-3 px-4" id="bio" rows="4">Passionate software developer interested in web technologies and data science.</textarea>
                            </div>
                            <div class="col-md-12 pt-3">
                                <button type="submit" class="btn btn-primary px-5 py-3 fw-bold rounded-3 shadow-sm">Save Changes</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Change Password Section (Merged as requested) -->
            <div class="col-lg-4">
                <div class="card p-5 border-0 shadow-sm rounded-4 h-100">
                    <div class="text-center mb-4">
                        <div class="bg-warning bg-opacity-10 p-3 rounded-circle d-inline-block mb-3">
                            <i class="bi bi-shield-lock text-warning fs-3"></i>
                        </div>
                        <h5 class="fw-bold">Change Password</h5>
                        <p class="small text-muted">Keep your account secure with a strong password.</p>
                    </div>
                    
                    <form action="#" method="POST">
                        <div class="mb-3">
                            <label for="currentPass" class="form-label fw-medium">Current Password</label>
                            <input type="password" class="form-control py-3 rounded-3" id="currentPass" placeholder="••••••••">
                        </div>
                        <div class="mb-3">
                            <label for="newPass" class="form-label fw-medium">New Password</label>
                            <input type="password" class="form-control py-3 rounded-3" id="newPass" placeholder="••••••••">
                        </div>
                        <div class="mb-4">
                            <label for="confirmPass" class="form-label fw-medium">Confirm New Password</label>
                            <input type="password" class="form-control py-3 rounded-3" id="confirmPass" placeholder="••••••••">
                        </div>
                        <button type="submit" class="btn btn-warning w-100 py-3 fw-bold rounded-3 text-white shadow-sm">
                            Update Password
                        </button>
                    </form>

                    <div class="mt-5 pt-4 border-top">
                        <h6 class="fw-bold mb-3 d-flex align-items-center">
                            <i class="bi bi-info-circle text-primary me-2"></i> Need Help?
                        </h6>
                        <p class="small text-muted mb-0">If you forgot your password, please contact support at <a href="mailto:support@devassess.com" class="text-decoration-none">support@devassess.com</a></p>
                    </div>
                </div>
            </div>
        </div>
    </main>

@endsection