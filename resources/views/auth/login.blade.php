<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Login - Aplikasi Laporan Pertanggungjawaban K-Means</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="{{ asset('assets/css/login.css') }}" rel="stylesheet">
</head>

<body>
    <div class="bg-shape1"></div>
    <div class="bg-shape2"></div>

    <div class="login-wrapper">
        <div class="login-left d-none d-md-flex">
            <div class="login-left-content">
                <h2>Aplikasi Laporan<br>Pertanggungjawaban<br>K-Means</h2>
                <p class="mt-3">Sistem terintegrasi untuk pengelolaan, prediksi, dan pelaporan LKPJ</p>
                <div class="mt-5">
                    <i class="fas fa-chart-line fa-2x me-3 opacity-75"></i>
                    <i class="fas fa-file-alt fa-2x me-3 opacity-75"></i>
                    <i class="fas fa-shield-alt fa-2x opacity-75"></i>
                </div>
            </div>
        </div>

        <div class="login-right">
            <div class="login-header">
                <h3>Welcome Back! 👋</h3>
                <p>Silakan masuk ke akun Anda untuk melanjutkan.</p>
            </div>

            @if(session('success'))
            <div class="alert alert-success d-flex align-items-center" role="alert">
                <i class="fas fa-check-circle me-2"></i>
                <div>{{ session('success') }}</div>
            </div>
            @endif

            @if($errors->any())
            <div class="alert alert-danger d-flex align-items-center" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>
                <div>{{ $errors->first() }}</div>
            </div>
            @endif

            <form action="{{ url('/login') }}" method="POST">
                @csrf

                <div class="form-floating mb-4">
                    <input type="email"
                        class="form-control @error('email') is-invalid @enderror"
                        id="email" name="email" value="{{ old('email') }}" required autofocus
                        placeholder="name@example.com" />
                    <label for="email"><i class="far fa-envelope me-2"></i>Email address</label>
                    @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-floating mb-4">
                    <input type="password"
                        class="form-control @error('password') is-invalid @enderror"
                        id="password" name="password" required
                        placeholder="Password" />
                    <label for="password"><i class="fas fa-lock me-2"></i>Password</label>
                    @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-login">
                    Login
                </button>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>