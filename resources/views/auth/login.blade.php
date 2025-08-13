<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login E-Learning</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #8E2DE2, #4A00E0);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', sans-serif;
        }

        .login-card {
            background-color: white;
            padding: 30px 40px;
            border-radius: 20px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
            width: 100%;
            max-width: 400px;
        }

        .login-card h3 {
            font-weight: bold;
            text-align: center;
            margin-bottom: 10px;
        }

        .login-card p {
            text-align: center;
            margin-bottom: 30px;
            font-size: 14px;
            color: #666;
        }

        .form-control,
        .form-select {
            border-radius: 10px;
        }

        .btn-login,
        .btn-register {
            border-radius: 50px;
            font-weight: bold;
            color: white;
            padding: 10px;
            border: none;
        }

        .btn-login {
            background: linear-gradient(to right, #00C9FF, #92FE9D);
        }

        .btn-register {
            background: linear-gradient(to right, #f857a6, #ff5858);
        }

        .text-small {
            font-size: 0.85rem;
        }

        .form-group {
            margin-bottom: 1rem;
        }
    </style>
</head>

<body>

    <div class="login-card">
        <div class="text-center mb-4">
            <img src="{{asset('storage/profil/profil.jpeg') }}" alt="Logo" width="280"> {{-- Ganti logo sesuai kebutuhan --}}
            <h3 class="mt-2">E-LEARNING LOGIN</h3>
            <p>Silakan login untuk melanjutkan</p>
        </div>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                    <input id="username" type="text" class="form-control @error('username') is-invalid @enderror"
                        name="username" value="{{ old('username') }}" required autofocus>
                </div>
                @error('username')
                    <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                    <input id="password" type="password" class="form-control @error('password') is-invalid @enderror"
                        name="password" required autocomplete="current-password">
                </div>
                @error('password')
                    <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
            </div>


            <div class="d-grid mb-2">
                <button type="submit" class="btn btn-login">LOGIN</button>
            </div>

            <div class="d-grid mb-3">
                <a href="{{ route('register') }}" class="btn btn-register">DAFTAR AKUN SISWA?</a>
            </div>

            <div class="text-center">
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-white text-small">Forgot password?</a>
                @endif
            </div>
        </form>
    </div>

</body>

</html>
