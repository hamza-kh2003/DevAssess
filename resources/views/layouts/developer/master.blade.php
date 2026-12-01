<!DOCTYPE html>
<html lang="en">

@include('layouts.developer.head')

<body>

    <!-- Navbar -->
    @include('layouts.developer.navbar')

    <!-- Main Content -->
    @yield('content')

    <!-- Footer -->
    @include('layouts.developer.footer')
</body>
</html>
