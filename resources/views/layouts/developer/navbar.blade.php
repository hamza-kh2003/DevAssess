  @if (!isset($hideNavbar) || !$hideNavbar)
    <!-- Navbar -->
    <nav class=" navbar navbar-expand-lg sticky-top" id="mainNavbar">
        <div class="container py-1">
            <a class="navbar-brand d-flex align-items-center" href="dashboard.html">
                <i class="bi bi-code-square text-primary fs-3 me-2"></i>
                <span class="fw-bold fs-4">DevAssess</span>
            </a>
            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">

    <li class="nav-item">
        <a class="nav-link px-3 {{ request()->is('/') ? 'active' : '' }}"
           href="{{ route('developer.dashboard') }}">
            Dashboard
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link px-3 {{ request()->is('exams') ? 'active' : '' }}"
           href="{{ route('developer.exams') }}">
            Available Exams
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link px-3 {{ request()->is('exams-history') ? 'active' : '' }}"
           href="{{ route('developer.exams-history') }}">
            My Exams
        </a>
    </li>

</ul>
                <div class="dropdown">
                    <a class="btn d-flex align-items-center border-0 dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        <img src="https://ui-avatars.com/api/?name=John+Doe&background=6366f1&color=fff" class="rounded-circle me-2" width="35" height="35" alt="Profile">
                        <span class="fw-medium">John Doe</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end border-0 shadow-sm mt-2 p-2">
                        <li><a class="dropdown-item rounded-2 py-2" href="{{route('developer.profile')}}"><i class="bi bi-person me-2"></i> Profile</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><form action="{{ route('logout') }}" method="POST" class="m-0">
                                @csrf
                                <button type="submit" class="dropdown-item rounded-2 py-2 text-danger">
                                    <i class="bi bi-box-arrow-right me-2"></i> Logout
                                </button>
                            </form></li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>
@endif
  
  