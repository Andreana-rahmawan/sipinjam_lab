<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk — SiPinjamLab</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #F8FAFC;
            color: #0F172A;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
        }

        h1, .font-heading {
            font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
            letter-spacing: -0.02em;
        }

        .login-card {
            width: 100%;
            max-width: 420px;
            background-color: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-radius: 0.75rem;
        }

        .form-label {
            font-size: 0.8125rem;
            font-weight: 600;
            color: #0F172A;
            margin-bottom: 0.375rem;
        }

        .form-control {
            border-color: #CBD5E1;
            border-radius: 0.5rem;
            font-size: 0.875rem;
            padding: 0.625rem 0.75rem;
        }

        .form-control:focus {
            border-color: #2563EB;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }

        .btn-primary {
            background-color: #2563EB;
            border-color: #2563EB;
            font-weight: 600;
            font-size: 0.875rem;
            padding: 0.625rem 1rem;
            border-radius: 0.5rem;
        }

        .btn-primary:hover,
        .btn-primary:focus {
            background-color: #1D4ED8;
            border-color: #1D4ED8;
        }
    </style>
</head>
<body>
    <div class="login-card p-4 p-sm-5">
        <div class="mb-4">
            <div class="d-flex align-items-center gap-2 mb-3">
                <span class="d-inline-flex align-items-center justify-content-center rounded-2" style="width: 36px; height: 36px; background-color: #0F172A;">
                    <i class="bi bi-cpu text-white"></i>
                </span>
                <div>
                    <div class="font-heading fw-bold" style="font-size: 1.05rem; color: #0F172A; line-height: 1.2;">SiPinjamLab</div>
                    <div class="text-muted" style="font-size: 0.75rem;">Sistem Informasi Peminjaman Inventaris Lab</div>
                </div>
            </div>

            <h1 class="h5 fw-bold mb-1">Masuk ke Panel Petugas</h1>
            <p class="text-muted small mb-0">Silakan masuk menggunakan akun petugas laboratorium yang terdaftar.</p>
        </div>

        @if (session('success'))
            <div class="alert alert-success py-2 px-3 small mb-3" style="background-color: #F0FDF4; border-color: #BBF7D0; color: #166534;">
                {{ session('success') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.attempt') }}" novalidate>
            @csrf

            <div class="mb-3">
                <label for="email" class="form-label">Email Petugas</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    class="form-control @error('email') is-invalid @enderror"
                    placeholder="admin@lab.ac.id"
                    autocomplete="email"
                    autofocus
                    required
                >
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Kata Sandi</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    class="form-control @error('password') is-invalid @enderror"
                    placeholder="Masukkan kata sandi"
                    autocomplete="current-password"
                    required
                >
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4 form-check">
                <input type="checkbox" class="form-check-input" id="remember" name="remember" {{ old('remember') ? 'checked' : '' }}>
                <label class="form-check-label small text-secondary" for="remember">Ingat sesi saya</label>
            </div>

            <button type="submit" class="btn btn-primary w-100">
                Masuk ke Sistem
            </button>
        </form>

        <div class="mt-4 pt-3 border-top text-center" style="border-color: #F1F5F9 !important;">
            <span class="text-muted" style="font-size: 0.75rem;">
                Akses khusus petugas &amp; asisten laboratorium
            </span>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
