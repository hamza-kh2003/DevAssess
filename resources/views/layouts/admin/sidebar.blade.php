<!-- Sidebar -->
    <aside class="sidebar">
        <div class="px-4 py-4 mb-2">
            <h4 class="text-white fw-bold mb-0"><i class="bi bi-code-square me-2"></i> DevAssess</h4>
        </div>
        <nav class="nav flex-column">
            <a class="nav-link {{ request()->is('admin/dashboard') ? 'active' : '' }}" href="{{route('admin.dashboard')}}"><i class="bi bi-grid-fill"></i> Dashboard</a>
            <a class="nav-link {{ request()->is('admin/exams-management') ? 'active' : '' }}" href="{{route('admin.exams-management')}}"><i class="bi bi-file-earmark-text-fill"></i> Exams</a>
            <a class="nav-link {{ request()->is('admin/fields-management') ? 'active' : '' }}" href="{{route('admin.fields-management')}}"><i class="bi bi-layers-fill"></i> Fields</a>
            <a class="nav-link {{ request()->is('admin/developer-results') ? 'active' : '' }}" href="{{route('admin.developer-results')}}"><i class="bi bi-award-fill"></i> Exam Results</a>
            <a class="nav-link {{ request()->is('admin/developers') ? 'active' : '' }}" href="{{route('admin.developers')}}"><i class="bi bi-people-fill"></i> Developers</a>
            <a class="nav-link mt-auto {{ request()->is('admin/profile') ? 'active' : '' }}" href="{{route('admin.profile')}}"><i class="bi bi-person-fill"></i> Profile</a>
            <a class="nav-link text-danger mt-3" href="login.html"><i class="bi bi-box-arrow-right"></i> Logout</a>
        </nav>
    </aside>