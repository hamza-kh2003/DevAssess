<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - DevAssess</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center min-vh-100">
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5 col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <div class="text-center mb-4">
                    <h4 class="fw-bold text-primary mb-1">DevAssess</h4>
                    <p class="text-muted small mb-0">Sign in to your account</p>
                </div>

                @if ($errors->any())
                    <div class="alert alert-danger small rounded-3">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ route('login.submit') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="email" class="form-label fw-medium">Email</label>
                        <input type="email" name="email" id="email" value="{{ old('email') }}"
                               class="form-control py-2 @error('email') is-invalid @enderror" required autofocus>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label fw-medium">Password</label>
                        <input type="password" name="password" id="password"
                               class="form-control py-2 @error('password') is-invalid @enderror" required>
                    </div>

                    <div class="mb-4 form-check">
                        <input type="checkbox" name="remember" id="remember" value="1" class="form-check-input" @checked(old('remember'))>
                        <label for="remember" class="form-check-label small">Remember me</label>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2 fw-bold rounded-3">
                        Sign In
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>