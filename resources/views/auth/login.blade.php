<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk — Presensi &amp; Logbook PKL Diskominfo Banyumas</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #0A1E3E 0%, #0F2C59 55%, #1D5D9B 100%);
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.25rem;
        }
        .login-card {
            width: 100%;
            max-width: 420px;
            border: 0;
            border-radius: 18px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, .26);
            overflow: hidden;
        }
        .login-header {
            background: #0F2C59;
            color: #fff;
            padding: 1.75rem 1.75rem 1.4rem;
            text-align: center;
        }
        .login-icon {
            width: 54px;
            height: 54px;
            border-radius: 14px;
            background: rgba(255, 255, 255, .14);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.6rem;
            margin-bottom: .75rem;
        }
        .btn-navy { background: #0F2C59; color: #fff; border: 0; padding: .68rem 1rem; font-weight: 600; }
        .btn-navy:hover { background: #1D5D9B; color: #fff; }
        .form-control:focus { border-color: #1D5D9B; box-shadow: 0 0 0 .2rem rgba(29, 93, 155, .18); }
    </style>
</head>
<body>
    <div class="card login-card">
        <div class="login-header">
            <div class="login-icon"><i class="bi bi-building-check"></i></div>
            <h5 class="fw-bold mb-1">Presensi &amp; Logbook PKL</h5>
            <div class="small opacity-75">{{ config('pkl.instansi') }}</div>
        </div>

        <div class="card-body p-4">
            @if (session('success'))
                <div class="alert alert-success small border-0 py-2">
                    <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger small border-0 py-2">
                    <i class="bi bi-exclamation-circle me-1"></i> {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.store') }}">
                @csrf

                <div class="mb-3">
                    <label for="login" class="form-label small fw-semibold">Username atau Email</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="bi bi-person"></i></span>
                        <input type="text" id="login" name="login" class="form-control @error('login') is-invalid @enderror"
                               value="{{ old('login') }}" placeholder="Masukkan username atau email" required autofocus>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label small fw-semibold">Password</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="bi bi-lock"></i></span>
                        <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror"
                               placeholder="Masukkan password" required>
                        <button type="button" class="btn btn-outline-secondary bg-light text-muted border"
                                id="togglePassword" aria-label="Tampilkan password" title="Tampilkan password">
                            <i class="bi bi-eye" id="togglePasswordIcon"></i>
                        </button>
                    </div>
                </div>

                <div class="form-check mb-4">
                    <input class="form-check-input" type="checkbox" id="remember" name="remember" value="1" @checked(old('remember'))>
                    <label class="form-check-label small text-muted" for="remember">Ingat saya di perangkat ini</label>
                </div>

                <button type="submit" class="btn btn-navy w-100">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Masuk
                </button>
            </form>

            <div class="text-center text-muted small mt-4 pt-3 border-top">
                <i class="bi bi-shield-lock me-1"></i> Sistem internal khusus anggota PKL Diskominfo Banyumas.
            </div>
        </div>
    </div>

    <script>
        (function () {
            const toggleBtn = document.getElementById('togglePassword');
            const passwordInput = document.getElementById('password');
            const toggleIcon = document.getElementById('togglePasswordIcon');

            toggleBtn.addEventListener('click', function () {
                const isHidden = passwordInput.type === 'password';
                passwordInput.type = isHidden ? 'text' : 'password';
                toggleIcon.className = isHidden ? 'bi bi-eye-slash' : 'bi bi-eye';
                toggleBtn.setAttribute('aria-label', isHidden ? 'Sembunyikan password' : 'Tampilkan password');
                toggleBtn.setAttribute('title', isHidden ? 'Sembunyikan password' : 'Tampilkan password');
            });
        })();
    </script>
</body>
</html>
