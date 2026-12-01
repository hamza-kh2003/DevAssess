<!-- Header -->
<header class="admin-navbar d-flex justify-content-between align-items-center">
    <div class="d-flex align-items-center">
        <h4 class="fw-bold mb-0 text-primary">DevAssess <span class="text-dark">Admin</span></h4>
    </div>
    <div class="d-flex align-items-center gap-3">
        <div class="text-end d-none d-sm-block">
            <p class="mb-0 small fw-bold">Welcome back, {{ auth()->user()->name ?? 'Admin' }}!</p>
            <p class="mb-0 small text-muted">System Administrator</p>
        </div>
        <div class="dropdown">
            <a class="btn d-flex align-items-center border-0 p-0" href="#" data-bs-toggle="dropdown">
                <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name ?? 'Admin') }}&background=0ea5e9&color=fff"
                     class="rounded-circle border border-2 border-white shadow-sm"
                     width="40" height="40" alt="Admin">
            </a>
            <ul class="dropdown-menu dropdown-menu-end border-0 shadow-sm rounded-4 mt-2">
                <li>
                    <a class="dropdown-item py-2 px-3" href="{{ route('admin.profile') }}">
                        <i class="bi bi-person-fill me-2"></i> Profile
                    </a>
                </li>
                <li><hr class="dropdown-divider opacity-50"></li>
                <li>
                    <form action="{{ route('logout') }}" method="POST" class="m-0">
                        @csrf
                        <button type="submit" class="dropdown-item py-2 px-3 text-danger">
                            <i class="bi bi-box-arrow-right-fill me-2"></i> Logout
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</header>