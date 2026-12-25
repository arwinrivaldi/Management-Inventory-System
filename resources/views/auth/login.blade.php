@php
    // Pesan bawaan Laravel masih berbahasa Inggris; tampilkan versi Indonesia.
    $pesanError = $errors->first('email') ?: $errors->first('password');
    if ($pesanError === trans('auth.failed')) {
        $pesanError = 'Email atau password salah. Silakan coba lagi.';
    } elseif ($errors->has('email') && str_contains($pesanError, 'seconds')) {
        preg_match('/(\d+)/', $pesanError, $m);
        $pesanError = 'Terlalu banyak percobaan login. Coba lagi dalam ' . ($m[1] ?? 'beberapa') . ' detik.';
    }
@endphp
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk · POS Gudang Gasing</title>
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

        {{-- ============ PANEL KIRI: identitas & cuplikan dashboard ============ --}}
        <section class="login-hero">
            <div class="login-hero__brand">
                <span class="login-hero__logo"><img src="/images/favicon.png" alt="POS Gudang"></span>
                <span>POS Gudang Gasing</span>
            </div>

            <div class="login-hero__copy">
                <h1>Kelola gudang lebih rapi, dari satu tempat.</h1>
                <p>Barang masuk, barang keluar, bon permintaan, stock opname, dan kartu stok, semuanya tercatat dan
                    bisa dipantau kapan saja.</p>
            </div>

            {{-- Ilustrasi: miniatur kartu dashboard --}}
            <div class="login-preview" aria-hidden="true">
                <div class="login-preview__card">
                    <span class="stat-card__icon purple"><i class="mdi mdi-cube-outline"></i></span>
                    <small>Stok Aman</small>
                    <strong>92%</strong>
                    <div class="stat-progress"><span style="width: 92%"></span></div>
                </div>
                <div class="login-preview__card">
                    <span class="stat-card__icon yellow"><i class="mdi mdi-tray-arrow-down"></i></span>
                    <small>Barang Masuk</small>
                    <strong>128</strong>
                    <div class="stat-progress"><span style="width: 70%"></span></div>
                </div>
                <div class="login-preview__chart">
                    @foreach ([[40, 70, 55], [60, 35, 80], [30, 90, 45], [75, 50, 65], [50, 65, 35]] as $grup)
                        <div class="login-preview__bars">
                            <i style="height: {{ $grup[0] }}%; background: #fff"></i>
                            <i style="height: {{ $grup[1] }}%; background: #f9a65a"></i>
                            <i style="height: {{ $grup[2] }}%; background: #b9a7ff"></i>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- ============ PANEL KANAN: form login ============ --}}
        <main class="login-panel">
            <div class="login-card">
                <div class="login-card__mobile-brand">
                    <img src="/images/favicon.png" alt="POS Gudang">
                    <span>POS Gudang Gasing</span>
                </div>

                <h2>Selamat datang 👋</h2>
                <p class="text-muted mb-4">Masuk dengan akun yang diberikan admin gudang.</p>

                @if (session('status'))
                    <div class="alert alert-success">{{ session('status') }}</div>
                @endif

                @if ($pesanError)
                    <div class="alert alert-danger d-flex gap-2 align-items-start">
                        <i class="mdi mdi-alert-circle-outline fs-5 lh-1"></i>
                        <span>{{ $pesanError }}</span>
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" novalidate>
                    @csrf

                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <div class="login-input">
                            <i class="mdi mdi-email-outline"></i>
                            <input id="email" type="email" name="email" value="{{ old('email') }}"
                                class="form-control @error('email') is-invalid @enderror" placeholder="Masukkan Email"
                                required autofocus autocomplete="username">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <div class="login-input">
                            <i class="mdi mdi-lock-outline"></i>
                            <input id="password" type="password" name="password"
                                class="form-control @error('password') is-invalid @enderror" placeholder="Masukkan password"
                                required autocomplete="current-password">
                            <button type="button" class="login-input__toggle" id="togglePassword"
                                aria-label="Tampilkan password">
                                <i class="mdi mdi-eye-outline"></i>
                            </button>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <label class="d-inline-flex align-items-center gap-2 mb-0" for="remember_me">
                            <input id="remember_me" type="checkbox" name="remember" class="form-check-input m-0">
                            <span>Ingat saya</span>
                        </label>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="small fw-medium">Lupa password?</a>
                        @endif
                    </div>

                    <button type="submit" class="btn btn-primary w-100 login-submit" id="btnMasuk">
                        <span>Masuk</span> <i class="mdi mdi-arrow-right"></i>
                    </button>
                </form>

                <p class="login-footnote">© {{ date('Y') }} PT Waskita Beton Precast, Tbk - Plant Gasing</p>
            </div>
        </main>
    </div>

    <script>
        (function() {
            const input = document.getElementById('password');
            const toggle = document.getElementById('togglePassword');
            toggle.addEventListener('click', () => {
                const tampil = input.type === 'password';
                input.type = tampil ? 'text' : 'password';
                toggle.innerHTML = '<i class="mdi ' + (tampil ? 'mdi-eye-off-outline' : 'mdi-eye-outline') + '"></i>';
                toggle.setAttribute('aria-label', tampil ? 'Sembunyikan password' : 'Tampilkan password');
            });

            // Cegah klik ganda saat login sedang diproses
            document.querySelector('form').addEventListener('submit', () => {
                const btn = document.getElementById('btnMasuk');
                btn.disabled = true;
                btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Memproses...';
            });
        })();
    </script>

    {{-- Popup setelah auto-logout karena aplikasi tidak dipakai --}}
    @if (session()->has('sesi_habis') || request('sesi') === 'habis')
        @php $menitIdle = (int) (session('sesi_habis') ?: config('session.idle_timeout')); @endphp
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            (function () {
                // Bersihkan ?sesi=habis dari URL supaya popup tidak muncul lagi saat refresh
                if (location.search.includes('sesi=habis')) {
                    history.replaceState(null, '', location.pathname);
                }
                const pesan = 'Anda otomatis keluar karena tidak ada aktivitas' +
                    @json($menitIdle > 0 ? " selama {$menitIdle} menit" : '') +
                    '. Silakan login kembali untuk melanjutkan.';
                const tampil = () => Swal.fire({
                    icon: 'info',
                    title: 'Sesi Anda telah berakhir',
                    text: pesan,
                    confirmButtonText: 'Login Kembali',
                    confirmButtonColor: '#1f9e8f',
                    allowOutsideClick: false,
                }).then(() => document.getElementById('email').focus());

                if (window.Swal) tampil();
                else alert('Sesi Anda telah berakhir. ' + pesan);
            })();
        </script>
    @endif
</body>

</html>
