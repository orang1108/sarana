<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
    <title>Login | Sistem Aspirasi</title>

    {{-- Bootstrap 5 --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

   <style>
    body {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        font-family: 'Segoe UI', sans-serif;
        background: linear-gradient(135deg, #e9d5ff, #c4b5fd, #a78bfa);
    }

    .login-card {
        max-width: 400px;
        width: 100%;
        padding: 32px;
        background: #fff;
        border-radius: 18px;
        box-shadow: 0 15px 35px rgba(124,58,237,.25);
    }

    .login-title {
        font-weight: 700;
        color: #7c3aed;
    }

    .btn-gradient {
        border: 0;
        color: #fff;
        font-weight: 600;
        border-radius: 10px;
        background: linear-gradient(135deg, #a78bfa, #7c3aed);
    }

    .btn-gradient:hover {
        opacity: .95;
        color: #fff;
    }

    .form-control {
        border-radius: 10px;
    }

    .form-control:focus {
        border-color: #7c3aed;
        box-shadow: 0 0 0 .2rem rgba(124,58,237,.25);
    }
</style>

</head>
<body>
  <div class="login-card">
    <h3 class="text-center login-title mb-3">
        Sistem Aspirasi
    </h3>
    <p class="text-center text-muted mb-4">
        Silakan login menggunakan email
    </p>

    @if($errors->any())
        <div class="alert alert-danger text-center">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        {{-- EMAIL --}}
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email"
                   name="email"
                   class="form-control"
                   placeholder="contoh@email.com"
                   required>
        </div>

        {{-- PASSWORD --}}
        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password"
                   name="password"
                   class="form-control"
                   placeholder="••••••••"
                   required>
        </div>

        <button type="submit" class="btn btn-gradient w-100 py-2">
            Login
        </button>
    </form>
</div>
</body>
</html>
</html>
