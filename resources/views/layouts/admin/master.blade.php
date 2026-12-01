<!DOCTYPE html>
<html lang="en">

@include('layouts.admin.head')

<body>

    <!-- Sidebar -->
    @include('layouts.admin.sidebar')

    <!-- Main Content -->
    @yield('content')

    <!-- Footer -->
    @include('layouts.admin.footer')
</body>
</html>
