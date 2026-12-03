<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login — Eventbrightos</title>
    <link href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/eventbrightos.css') }}" rel="stylesheet">
</head>
<body class="eb-body eb-bg-cream min-vh-100 d-flex align-items-center py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-4">
                <div class="eb-contact-form-card shadow-sm">
                    <div class="text-center mb-4">
                        <img src="{{ asset('images/eventbrightos/eventbrightos-official-brand.jpg') }}" alt="Eventbrightos Logo" class="rounded-circle mb-2 border" width="64" height="64" style="object-fit: cover;">
                        <p class="eb-eyebrow mb-1">EVENTBRIGHTOS</p>
                        <h1 class="eb-modal-title mb-1">Admin Sign In</h1>
                        <p class="small text-muted mb-0">Manage inquiries, events, photos, and videos.</p>
                    </div>

                    @if ($errors->any())
                        <div class="alert alert-danger border-0 small mb-3" role="alert">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <form action="{{ route('admin.login.submit') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="email" class="form-label eb-form-label">Email Address</label>
                            <input type="email" class="form-control eb-form-control" id="email" name="email" value="{{ old('email') }}" required autofocus>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label eb-form-label">Password</label>
                            <input type="password" class="form-control eb-form-control" id="password" name="password" required>
                        </div>
                        <div class="form-check mb-4">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember">
                            <label class="form-check-label small" for="remember">Keep me signed in</label>
                        </div>
                        <button type="submit" class="btn eb-btn-gold w-100 mb-3">
                            Sign In <i class="bi bi-arrow-right ms-1"></i>
                        </button>
                        <div class="text-center">
                            <a href="{{ route('home') }}" class="small text-muted text-decoration-none">
                                <i class="bi bi-arrow-left me-1"></i> Back to Public Website
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
