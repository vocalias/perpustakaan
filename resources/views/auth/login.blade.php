<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Perpustakaan Sekolah</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            background-color: #f4f8fb;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', sans-serif;
        }

        .login-container {
            width: 100%;
            max-width: 420px;
        }

        .card {
            border: none;
            border-radius: 14px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
        }

        .card-header {
            background-color: #1e6f5c;
            color: white;
            text-align: center;
            padding: 25px 20px;
            border-radius: 14px 14px 0 0;
        }

        .logo {
            width: 55px;
            height: 55px;
            background-color: white;
            color: #1e6f5c;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 10px;
            font-size: 28px;
        }

        .card-header h4 {
            margin-bottom: 4px;
            font-weight: 600;
        }

        .card-body {
            padding: 30px;
        }

        .form-label {
            font-weight: 500;
            color: #1e6f5c;
        }

        .form-control {
            padding: 10px 12px;
            border-radius: 8px;
        }

        .form-control:focus {
            border-color: #1e6f5c;
            box-shadow: 0 0 0 0.2rem rgba(30, 111, 92, 0.25);
        }

        .btn-primary {
            background-color: #1e6f5c;
            border: none;
            padding: 10px;
            border-radius: 8px;
            font-weight: 500;
        }

        .btn-primary:hover {
            background-color: #155b4b;
        }

        .register-link a {
            color: #1e6f5c;
            font-weight: 500;
        }

        .register-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>

    <div class="login-container">
        <div class="card">
            <div class="card-header">
                <!-- Logo -->
                <div class="logo">
                    <i class="bi bi-book"></i>
                </div>
                <h4>Login</h4>
                <small>Perpustakaan Sekolah</small>
            </div>

            <div class="card-body">

                @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <form action="{{ route('login') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input
                            type="email"
                            name="email"
                            id="email"
                            class="form-control"
                            placeholder="nama@email.com"
                            required
                            autofocus>
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label">Password</label>
                        <input
                            type="password"
                            name="password"
                            id="password"
                            class="form-control"
                            placeholder="Masukkan password"
                            required>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">
                            Login
                        </button>
                    </div>
                </form>

                <div class="text-center mt-4 register-link">
                    <p class="mb-1 text-muted">Belum punya akun?</p>
                    <a href="{{ route('register') }}">Daftar Sekarang</a>
                </div>

            </div>
        </div>
    </div>

</body>

</html>