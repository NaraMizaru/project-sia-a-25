<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - {{ $companySetting->app_name ?? 'SIAK' }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f1f5f9;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .btn-primary {
            background-color: {{ $companySetting->primary_color ?? '#0d6efd' }};
            border-color: {{ $companySetting->primary_color ?? '#0d6efd' }};
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5 col-lg-4">
                <div class="card shadow-sm border-0">
                    <div class="card-body p-4">
                        <div class="text-center mb-4">
                            @if(!empty($companySetting->logo))
                                <img src="{{ asset('storage/' . $companySetting->logo) }}" alt="Logo" style="height: 56px;" class="mb-2">
                            @else
                                <div class="display-6 mb-2" style="color: {{ $companySetting->primary_color ?? '#0d6efd' }};">
                                    <i class="fas fa-calculator"></i>
                                </div>
                            @endif
                            <h4 class="fw-bold mb-0">{{ $companySetting->app_name ?? 'SIAK' }}</h4>
                            <small class="text-muted">{{ $companySetting->company_name ?? 'PT Maju Sejahtera' }}</small>
                        </div>

                        @if($errors->any())
                            <div class="alert alert-danger py-2 small">
                                {{ $errors->first() }}
                            </div>
                        @endif

                        <form method="POST" action="{{ route('login.attempt') }}">
                            @csrf
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}" required autofocus placeholder="admin@siak.test">
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" name="password" id="password" class="form-control" required placeholder="••••••••">
                            </div>
                            <div class="mb-3 form-check">
                                <input type="checkbox" class="form-check-input" id="remember" name="remember">
                                <label class="form-check-label small" for="remember">Ingat saya</label>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-sign-in-alt me-1"></i> Masuk
                            </button>
                        </form>
                    </div>
                </div>
                <p class="text-center text-muted small mt-3">
                    Demo login: <code>admin@siak.test</code> / <code>password</code>
                </p>
            </div>
        </div>
    </div>
</body>
</html>
