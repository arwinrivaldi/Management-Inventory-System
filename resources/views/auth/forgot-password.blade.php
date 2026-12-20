@php
    // Pesan bawaan Laravel masih berbahasa Inggris; tampilkan versi Indonesia.
    $pesanStatus = session('status');
    if ($pesanStatus === trans('passwords.sent')) {
        $pesanStatus = 'Link reset password sudah dikirim ke email Anda. Silakan cek kotak masuk atau folder spam.';
    }

    $pesanError = $errors->first('email');
    if ($pesanError === trans('passwords.user')) {
        $pesanError = 'Email tersebut tidak terdaftar. Periksa kembali atau hubungi admin gudang.';
    } elseif ($pesanError === trans('passwords.throttled')) {
        $pesanError = 'Permintaan terlalu sering. Tunggu sebentar sebelum mencoba lagi.';
    } elseif ($pesanError && str_contains($pesanError, 'valid email')) {
        $pesanError = 'Format email tidak valid.';
    } elseif ($pesanError && str_contains($pesanError, 'required')) {
        $pesanError = 'Email wajib diisi.';
    }
@endphp
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lupa Password · POS Gudang Gasing</title>
    <link rel="icon" type="image/png" href="/images/favicon.png">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/template/assets/vendors/mdi/css/materialdesignicons.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="{{ asset('css/gudang-theme.css') }}?v={{ @filemtime(public_path('css/gudang-theme.css')) }}">
</head>

<body class="login-page">
    <div class="login-shell">

        {{-- ============ PANEL KIRI: identitas & langkah reset ============ --}}
        <section class="login-hero">
            <div class="login-hero__brand">
                <span class="login-hero__logo"><img src="/images/favicon.png" alt="POS Gudang"></span>
                <span>POS Gudang Gasing</span>
            </div>

            <div class="login-hero__copy">
                <h1>Lupa password? Tenang, bisa diatur ulang.</h1>
                <p>Masukkan email akun Anda. Kami akan mengirimkan link untuk membuat password baru.</p>
            </div>

            <div class="login-preview login-preview--steps" aria-hidden="true">
                <div class="login-preview__card">
                    <span class="stat-card__icon purple"><i class="mdi mdi-email-fast-outline"></i></span>
                    <small>Langkah 1</small>
                    <strong>Isi email</strong>
                </div>
                <div class="login-preview__card">
                    <span class="stat-card__icon yellow"><i class="mdi mdi-link-variant"></i></span>
                    <small>Langkah 2</small>
                    <strong>Buka link</strong>
                </div>
                <div class="login-preview__card">
                    <span class="stat-card__icon purple"><i class="mdi mdi-lock-reset"></i></span>
                    <small>Langkah 3</small>
                    <strong>Password baru</strong>
                </div>
            </div>
        </section>

        {{-- ============ PANEL KANAN: form lupa password ============ --}}
        <main class="login-panel">
            <div class="login-card">
                <div class="login-card__mobile-brand">
                    <img src="/images/favicon.png" alt="POS Gudang">
                    <span>POS Gudang Gasing</span>
                </div>

                <h2>Lupa Password 🔑</h2>
                <p class="text-muted mb-4">Masukkan email yang terdaftar, link reset password akan dikirim ke email
                    tersebut.</p>

                @if ($pesanStatus)
                    <div class="alert alert-success d-flex gap-2 align-items-start">
                        <i class="mdi mdi-check-circle-outline fs-5 lh-1"></i>
                        <span>{{ $pesanStatus }}</span>
                    </div>
                @endif

                @if ($pesanError)
                    <div class="alert alert-danger d-flex gap-2 align-items-start">
                        <i class="mdi mdi-alert-circle-outline fs-5 lh-1"></i>
                        <span>{{ $pesanError }}</span>
                    </div>
                @endif

                <form method="POST" action="{{ route('password.email') }}" novalidate id="formLupa">
                    @csrf

                    <div class="mb-4">
                        <label for="email" class="form-label">Email</label>
                        <div class="login-input">
                            <i class="mdi mdi-email-outline"></i>
                            <input id="email" type="email" name="email" value="{{ old('email') }}"
                                class="form-control @error('email') is-invalid @enderror"
                                placeholder="nama@perusahaan.com" required autofocus autocomplete="username">
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 login-submit" id="btnKirim">
                        <span>Kirim Link Reset</span> <i class="mdi mdi-send-outline"></i>
                    </button>
                </form>

                <div class="text-center mt-4">
                    <a href="{{ route('login') }}" class="small fw-medium">
                        <i class="mdi mdi-arrow-left"></i> Kembali ke halaman masuk
                    </a>
                </div>

                <p class="login-footnote">© {{ date('Y') }} POS Gudang Gasing</p>
            </div>
        </main>
    </div>

    <script>
        // Cegah klik ganda saat permintaan sedang diproses
        document.getElementById('formLupa').addEventListener('submit', () => {
            const btn = document.getElementById('btnKirim');
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Mengirim...';
        });
    </script>
</body>

</html>
