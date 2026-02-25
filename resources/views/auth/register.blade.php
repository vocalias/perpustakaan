<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi - Perpustakaan Sekolah</title>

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

        .register-container {
            width: 100%;
            max-width: 460px;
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

        .login-link a {
            color: #1e6f5c;
            font-weight: 500;
        }

        .login-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>

    <div class="register-container">
        <div class="card">
            <div class="card-header">
                <!-- Logo -->
                <div class="logo">
                    <i class="bi bi-book"></i>
                </div>
                <h4>Registrasi</h4>
                <small>Buat Akun Perpustakaan Baru</small>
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

                <form action="{{ route('register') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="name" class="form-label">Nama Lengkap</label>
                        <input
                            type="text"
                            name="name"
                            id="name"
                            class="form-control"
                            placeholder="Masukkan nama lengkap"
                            value="{{ old('name') }}"
                            required>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input
                            type="email"
                            name="email"
                            id="email"
                            class="form-control"
                            placeholder="nama@email.com"
                            value="{{ old('email') }}"
                            required>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input
                            type="password"
                            name="password"
                            id="password"
                            class="form-control"
                            placeholder="Minimal 8 karakter"
                            required>
                    </div>

                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                        <input
                            type="password"
                            name="password_confirmation"
                            id="password_confirmation"
                            class="form-control"
                            placeholder="Ulangi password"
                            required>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">
                            Daftar
                        </button>
                    </div>
                </form>

                <div class="text-center mt-4 login-link">
                    <p class="mb-1 text-muted">Sudah punya akun?</p>
                    <a href="{{ route('login') }}">Masuk di sini</a>
                </div>

            </div>
        </div>
    </div>

</body>

</html>