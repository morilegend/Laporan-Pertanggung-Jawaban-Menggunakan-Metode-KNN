<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>

<body style="background:rgb(167, 167, 167); font-family: 'Nunito', sans-serif; height: 100vh; display: flex; justify-content: center; align-items: center; margin: 0;">

    <div class="card p-4 shadow-sm" style="max-width: 450px; width: 100%; border-radius: 1rem; box-shadow: 0 8px 16px rgba(0,0,0,0.3);">
        <h3 class="text-center mb-4 fw-bold text-primary" style="color: #4e73df;">Create an Account</h3>

        @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form action="{{ route('register') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="name" class="form-label fw-semibold">Full Name</label>
                <input type="text"
                    class="form-control"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    required
                    style="border-radius: 0.25rem; border-color: #4e73df;">
            </div>

            <div class="mb-3">
                <label for="email" class="form-label fw-semibold">Email Address</label>
                <input type="email"
                    class="form-control"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    style="border-radius: 0.25rem; border-color: #4e73df;">
            </div>

            <div class="mb-3">
                <label for="password" class="form-label fw-semibold">Password</label>
                <input type="password"
                    class="form-control"
                    id="password"
                    name="password"
                    required
                    style="border-radius: 0.25rem; border-color: #4e73df;">
            </div>

            <div class="mb-4">
                <label for="password_confirmation" class="form-label fw-semibold">Confirm Password</label>
                <input type="password"
                    class="form-control"
                    id="password_confirmation"
                    name="password_confirmation"
                    required
                    style="border-radius: 0.25rem; border-color: #4e73df;">
            </div>

            <div class="mb-3">
                <label for="role" class="form-label fw-semibold">Mendaftar Sebagai?</label>
                <select name="role" id="role" class="form-select" required
                    style="border-radius: 0.25rem; border-color: #4e73df;">
                    <option value="" disabled selected>Choose role</option>
                    <option value="admin">Admin</option>
                    <option value="petugas">Petugas</option>
                    <option value="perangkat daerah">Perangkat Daerah</option>
                </select>
            </div>

            <div class="d-flex justify-content-center">
                <button type="submit"
                    class="btn btn-primary w-50 fw-semibold"
                    style="background-color: #4e73df; border: none;">
                    Register
                </button>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>