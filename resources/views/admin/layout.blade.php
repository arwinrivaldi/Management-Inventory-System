@php
    use App\Support\Rute;
    use App\Support\TugasPending;

    $authUser = auth()->user();
    $role = strtoupper((string) $authUser->role);

    $namaRole = [
        'ADMIN' => 'Admin Gudang',
        'STAFF' => 'Staff / Pemohon',
        'SUPERVISOR' => 'Kepala Seksi',
        'SUPERVISORPPIC' => 'Kepala Seksi PPIC',
        'MANAGER' => 'Manager',
    ][$role] ?? $role;

    // Inisial untuk avatar, mis. "Budi Santoso" -> "BS"
    $inisial = collect(preg_split('/\s+/', trim($authUser->name)))
        ->filter()
        ->take(2)
        ->map(fn ($kata) => mb_strtoupper(mb_substr($kata, 0, 1)))
        ->implode('') ?: 'U';

    $tugas = TugasPending::untuk($authUser);
    $totalTugas = array_sum(array_column($tugas, 'jumlah'));
    $badge = fn (string $kunci) => array_sum(array_column(array_filter($tugas, fn ($t) => $t['kunci'] === $kunci), 'jumlah'));

    // Satu daftar menu untuk semua role.
    // 'menu' = kunci hak akses di Rute::AKSES_MENU (null = semua role)
    // 'rute' = nama route tanpa prefix role, URL-nya dibuat sesuai role & nama user
    $menu = [
        ['section' => 'Menu'],
        ['label' => 'Dashboard', 'icon' => 'mdi-home-outline', 'menu' => null, 'rute' => 'dashboard', 'aktif' => ['dashboard', '*.dashboard']],

        ['section' => 'Transaksi'],
        ['label' => 'Material', 'icon' => 'mdi-cube-outline', 'menu' => 'material', 'rute' => 'materials.index', 'aktif' => ['*.materials.*']],
        ['label' => 'Barang Masuk', 'icon' => 'mdi-tray-arrow-down', 'menu' => 'barang-masuk', 'rute' => 'barang-masuk.index', 'aktif' => ['*.barang-masuk.*']],
        ['label' => 'Barang Keluar', 'icon' => 'mdi-tray-arrow-up', 'menu' => 'barang-keluar', 'rute' => 'barang-keluar.index', 'aktif' => ['*.barang-keluar.*'], 'badge' => 'barang_keluar'],
        ['label' => 'Bon Permintaan', 'icon' => 'mdi-file-document-edit-outline', 'menu' => 'bon-permintaan', 'rute' => 'bon-permintaan.index', 'aktif' => ['*.bon-permintaan.*'], 'badge' => 'bon'],
        ['label' => 'Stock Opname', 'icon' => 'mdi-clipboard-check-outline', 'menu' => 'stock-opname', 'rute' => 'stock-opname.index', 'aktif' => ['*.stock-opname.*'], 'badge' => 'opname'],

        ['section' => 'Laporan'],
        ['label' => 'Laporan Barang Masuk', 'icon' => 'mdi-file-download-outline', 'menu' => 'laporan', 'rute' => 'laporan.masuk', 'aktif' => ['*.laporan.masuk*']],
        ['label' => 'Laporan Barang Keluar', 'icon' => 'mdi-file-upload-outline', 'menu' => 'laporan', 'rute' => 'laporan.keluar', 'aktif' => ['*.laporan.keluar*']],
        ['label' => 'Kartu Stok', 'icon' => 'mdi-book-open-variant', 'menu' => 'kartu-stok', 'rute' => 'kartu-stok.index', 'aktif' => ['*.kartu-stok.*']],

        ['section' => 'Master'],
        ['label' => 'Vendor', 'icon' => 'mdi-store-outline', 'menu' => 'vendor', 'rute' => 'suppliers.index', 'aktif' => ['*.suppliers.*']],
        ['label' => 'Pegawai Plant', 'icon' => 'mdi-account-group-outline', 'menu' => 'pegawai', 'rute' => 'users.index', 'aktif' => ['*.users.*']],

        ['section' => 'Ai'],
        ['label' => 'Dokumen RAG', 'icon' => 'mdi-brain', 'menu' => 'dokumen-rag', 'rute' => 'dokumen-rag.index', 'aktif' => ['*.dokumen-rag.*']],
    ];

    // Saring sesuai hak akses role, lalu buang judul section yang tidak punya item
    $menuTampil = [];
    $sectionTertunda = null;
    foreach ($menu as $item) {
        if (isset($item['section'])) {
            $sectionTertunda = $item;
            continue;
        }
        if ($item['menu'] !== null && ! Rute::boleh($item['menu'], $authUser)) {
            continue;
        }
        if ($sectionTertunda) {
            $menuTampil[] = $sectionTertunda;
            $sectionTertunda = null;
        }
        $item['url'] = Rute::ke($item['rute']);
        $item['active'] = request()->routeIs(...$item['aktif']);
        $menuTampil[] = $item;
    }

    $judulHalaman = trim($__env->yieldContent('title'))
        ?: (collect($menuTampil)->firstWhere('active', true)['label'] ?? 'POS Gudang');
@endphp
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>{{ $judulHalaman }} · POS Gudang Gasing</title>
    <link rel="icon" type="image/png" href="/images/favicon.png">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="/template/assets/vendors/mdi/css/materialdesignicons.min.css">
    <link rel="stylesheet" href="/template/assets/vendors/ti-icons/css/themify-icons.css">
    <link rel="stylesheet" href="/template/assets/vendors/css/vendor.bundle.base.css">
    <link rel="stylesheet" href="/template/assets/vendors/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="/template/assets/vendors/bootstrap-datepicker/bootstrap-datepicker.min.css">
    <link rel="stylesheet" href="/template/assets/css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    {{-- Tema aplikasi: harus paling akhir agar menimpa gaya template --}}
    <link rel="stylesheet" href="{{ asset('css/gudang-theme.css') }}?v={{ @filemtime(public_path('css/gudang-theme.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/loader-waskita.css') }}?v={{ @filemtime(public_path('css/loader-waskita.css')) }}">

    {{-- Supaya sidebar tidak "berkedip" saat halaman dimuat --}}
    <script>
        if (window.innerWidth >= 992 && localStorage.getItem('railOpen') === '1') {
            document.documentElement.classList.add('rail-open-init');
        }
    </script>
    <style>
        html.rail-open-init .app-rail { width: var(--g-rail-open); }
        html.rail-open-init .app-main { margin-left: var(--g-rail-open); }
    </style>
    {{-- Format qty sesuai satuan (sama dengan App\Support\Qty): KG/TON/LITER 3 desimal, PCS/UNIT bulat --}}
    <script>
        (function () {
            const DESIMAL = @json(\App\Support\Qty::SATUAN_DESIMAL);
            const desimal = (s) => DESIMAL.includes(String(s || '').trim().toUpperCase());
            window.qtyDesimal = desimal;
            window.stepQty = (s) => (desimal(s) ? '0.001' : '1');
            window.formatQty = function (v, satuan) {
                if (v === null || v === undefined || v === '') return '-';
                const n = Number(v);
                if (!isFinite(n)) return String(v);
                const ada = String(satuan || '').trim() !== '';
                if (ada && desimal(satuan)) {
                    return n.toLocaleString('id-ID', { minimumFractionDigits: 3, maximumFractionDigits: 3 });
                }
                if (ada && Math.abs(n - Math.round(n)) < 0.0005) {
                    return Math.round(n).toLocaleString('id-ID');
                }
                return n.toLocaleString('id-ID', { maximumFractionDigits: 3 });
            };
        })();
    </script>
    @stack('styles')
</head>

<body>
    {{-- Loader halaman logo Waskita Precast --}}
    @include('admin.partials.loader')

    <div class="app-shell">

        {{-- ============================== SIDEBAR ============================== --}}
        <aside class="app-rail" id="appRail">
            <button type="button" class="app-rail__toggle" id="railToggle" aria-label="Buka / tutup menu">
                <i class="mdi mdi-menu"></i>
            </button>

            <a href="{{ url('/dashboard') }}" class="app-rail__brand">
                <img src="/images/favicon.png" alt="POS Gudang">
                <span>POS Gudang</span>
            </a>

            <ul class="app-rail__menu">
                @foreach ($menuTampil as $item)
                    @if (isset($item['section']))
                        <li class="app-rail__section">{{ $item['section'] }}</li>
                    @else
                        @php $jumlahBadge = isset($item['badge']) ? $badge($item['badge']) : 0; @endphp
                        <li>
                            <a href="{{ $item['url'] }}" @class(['app-rail__link', 'active' => $item['active']])
                                data-label="{{ $item['label'] }}" @if ($item['active']) aria-current="page" @endif>
                                <span class="app-rail__icon"><i class="mdi {{ $item['icon'] }}"></i></span>
                                <span class="app-rail__label">{{ $item['label'] }}</span>
                            </a>
                            @if ($jumlahBadge > 0)
                                <span class="app-rail__badge" title="{{ $jumlahBadge }} menunggu Anda">{{ $jumlahBadge > 99 ? '99+' : $jumlahBadge }}</span>
                            @endif
                        </li>
                    @endif
                @endforeach
            </ul>

            <div class="app-rail__user dropup">
                <a href="#" class="d-flex align-items-center gap-2 text-decoration-none dropdown-toggle"
                    data-bs-toggle="dropdown" aria-expanded="false" title="{{ $authUser->name }}">
                    <span class="app-avatar">{{ $inisial }}</span>
                    <span class="app-rail__user-text">
                        <strong>{{ $authUser->name }}</strong>
                        <small>{{ $namaRole }}</small>
                    </span>
                </a>
                <div class="dropdown-menu">
                    <div class="px-3 py-2">
                        <strong class="d-block">{{ $authUser->name }}</strong>
                        <small class="text-muted">{{ $namaRole }}</small>
                    </div>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="{{ route('profile.edit') }}">
                        <i class="mdi mdi-account-cog-outline me-2"></i> Profil
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="dropdown-item text-danger">
                            <i class="mdi mdi-logout me-2"></i> Keluar
                        </button>
                    </form>
                </div>
            </div>
        </aside>
        <div class="app-backdrop" id="railBackdrop"></div>

        {{-- ============================== KONTEN ============================== --}}
        <div class="app-main">
            <header class="app-topbar">
                <button type="button" class="app-icon-btn app-mobile-toggle" id="railMobileToggle" aria-label="Menu">
                    <i class="mdi mdi-menu"></i>
                </button>

                <div class="app-topbar__title">
                    <h1>{{ $judulHalaman }}</h1>
                    <small>{{ $authUser->name }} · {{ $namaRole }}</small>
                </div>

                <div class="app-topbar__actions">
                    <span class="app-chip">
                        <i class="mdi mdi-calendar-blank-outline"></i>
                        <span>{{ now()->locale('id')->isoFormat('D MMM YYYY') }}</span>
                    </span>

                    <div class="dropdown">
                        <button type="button" class="app-icon-btn dropdown-toggle" data-bs-toggle="dropdown"
                            aria-expanded="false" aria-label="Notifikasi">
                            <i class="mdi mdi-bell-outline"></i>
                            @if ($totalTugas > 0)
                                <span class="dot">{{ $totalTugas > 99 ? '99+' : $totalTugas }}</span>
                            @endif
                        </button>
                        <div class="dropdown-menu dropdown-menu-end notif-menu">
                            <div class="px-3 py-2 fw-semibold">Perlu Tindakan</div>
                            @forelse ($tugas as $t)
                                <a class="dropdown-item notif-item" href="{{ $t['url'] }}">
                                    <span class="notif-item__icon task-card {{ $t['warna'] }} m-0 p-0">
                                        <i class="mdi {{ $t['icon'] }}"></i>
                                    </span>
                                    <span>
                                        <strong class="d-block">{{ $t['label'] }}</strong>
                                        <small class="text-muted">{{ $t['jumlah'] }} {{ $t['keterangan'] }}</small>
                                    </span>
                                </a>
                            @empty
                                <div class="px-3 py-3 text-muted small">
                                    <i class="mdi mdi-check-circle-outline text-success"></i>
                                    Tidak ada yang menunggu Anda.
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </header>

            <main class="app-content">
                @yield('content')
            </main>

            <footer class="app-footer">
                PT Waskita Beton Precast, Tbk - Plant Gasing
            </footer>
        </div>
    </div>

    <script src="/template/assets/vendors/js/vendor.bundle.base.js"></script>{{-- jQuery + Bootstrap 5 + Popper --}}
    <script src="/template/assets/vendors/chart.js/chart.umd.js"></script>
    <script src="/template/assets/vendors/bootstrap-datepicker/bootstrap-datepicker.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        (function() {
            const body = document.body;
            const desktop = () => window.innerWidth >= 992;
            const tooltips = [];

            function pasangTooltip() {
                tooltips.forEach(t => t.dispose());
                tooltips.length = 0;
                if (!desktop() || body.classList.contains('rail-open') || !window.bootstrap) return;
                document.querySelectorAll('.app-rail__link[data-label]').forEach(el => {
                    tooltips.push(new bootstrap.Tooltip(el, {
                        title: el.dataset.label,
                        placement: 'right',
                        container: 'body',
                        trigger: 'hover'
                    }));
                });
            }

            if (document.documentElement.classList.contains('rail-open-init')) {
                body.classList.add('rail-open');
                document.documentElement.classList.remove('rail-open-init');
            }

            document.getElementById('railToggle').addEventListener('click', () => {
                body.classList.toggle('rail-open');
                localStorage.setItem('railOpen', body.classList.contains('rail-open') ? '1' : '0');
                pasangTooltip();
            });

            document.getElementById('railMobileToggle').addEventListener('click', () => body.classList.add('rail-mobile-open'));
            document.getElementById('railBackdrop').addEventListener('click', () => body.classList.remove('rail-mobile-open'));

            window.addEventListener('resize', () => {
                if (desktop()) body.classList.remove('rail-mobile-open');
                pasangTooltip();
            });

            pasangTooltip();
        })();
    </script>

    <script>
        /*
         * Popup konfirmasi global (SweetAlert2).
         * Pakai di <form> dengan atribut:
         *   data-konfirmasi="hapus|approve|reject|simpan|reset"
         *   data-judul="..."           judul popup (opsional)
         *   data-pesan="..."           teks utama
         *   data-info="..."            catatan kecil di bawah (opsional)
         *   data-alasan="nama_input"   (reject) wajib isi alasan, disalin ke input hidden ini
         * Dari JS: window.konfirmasi({ tipe, judul, pesan, info }) -> Promise<boolean>
         */
        (function () {
            const TIPE = {
                hapus:   { icon: 'warning',  judul: 'Hapus data?',        tombol: 'Ya, hapus',     warna: '#e5534b' },
                approve: { icon: 'question', judul: 'Setujui dokumen?',   tombol: 'Ya, setujui',   warna: '#1f9e8f' },
                reject:  { icon: 'warning',  judul: 'Tolak dokumen?',     tombol: 'Ya, tolak',     warna: '#e5534b' },
                simpan:  { icon: 'question', judul: 'Simpan data?',       tombol: 'Ya, simpan',    warna: '#1f9e8f' },
                reset:   { icon: 'warning',  judul: 'Kosongkan isian?',   tombol: 'Ya, reset',     warna: '#f9a65a' },
            };

            function isiHtml(pesan, info) {
                const wrap = document.createElement('div');
                if (pesan) {
                    const p = document.createElement('div');
                    p.textContent = pesan;
                    wrap.appendChild(p);
                }
                if (info) {
                    const s = document.createElement('div');
                    s.className = 'small text-muted mt-2';
                    s.textContent = info;
                    wrap.appendChild(s);
                }
                return wrap;
            }

            function bukaPopup(opsi) {
                const t = TIPE[opsi.tipe] || TIPE.approve;
                const config = {
                    icon: t.icon,
                    title: opsi.judul || t.judul,
                    html: isiHtml(opsi.pesan, opsi.info),
                    showCancelButton: true,
                    confirmButtonText: opsi.tombol || t.tombol,
                    cancelButtonText: 'Batal',
                    confirmButtonColor: t.warna,
                    cancelButtonColor: '#8a98a8',
                    reverseButtons: true,
                    focusCancel: opsi.tipe === 'hapus' || opsi.tipe === 'reject',
                };

                if (opsi.minta_alasan) {
                    Object.assign(config, {
                        input: 'textarea',
                        inputLabel: 'Alasan',
                        inputPlaceholder: 'Tulis alasan penolakan...',
                        inputAttributes: { maxlength: 500 },
                        inputValidator: (v) => (!v || !v.trim()) ? 'Alasan wajib diisi.' : undefined,
                    });
                }

                return Swal.fire(config);
            }

            window.konfirmasi = (opsi) => bukaPopup(opsi).then((r) => r.isConfirmed);

            document.addEventListener('submit', function (e) {
                const form = e.target;
                if (!form.matches('form[data-konfirmasi]') || form.dataset.terkonfirmasi === '1') return;

                e.preventDefault();

                bukaPopup({
                    tipe: form.dataset.konfirmasi,
                    judul: form.dataset.judul,
                    pesan: form.dataset.pesan,
                    info: form.dataset.info,
                    minta_alasan: !!form.dataset.alasan,
                }).then((r) => {
                    if (!r.isConfirmed) return;

                    if (form.dataset.alasan) {
                        form.querySelector(`[name="${form.dataset.alasan}"]`).value = r.value.trim();
                    }

                    form.dataset.terkonfirmasi = '1';
                    form.querySelectorAll('button[type=submit], button:not([type])').forEach((b) => b.disabled = true);
                    if (!window.loaderWaskita) {
                        Swal.fire({ title: 'Memproses...', allowOutsideClick: false, didOpen: () => Swal.showLoading() });
                    } else {
                        Swal.close();
                    }
                    HTMLFormElement.prototype.submit.call(form);
                });
            });
        })();
    </script>

    @if (session('success'))
        <script>
            Swal.fire({ icon: 'success', title: 'Berhasil!', text: @json(session('success')), confirmButtonColor: '#1f9e8f' });
        </script>
    @endif

    @if (session('error'))
        <script>
            Swal.fire({ icon: 'error', title: 'Gagal!', text: @json(session('error')), confirmButtonColor: '#f2766b' });
        </script>
    @endif

    {{-- AI Assistant IMS (tombol chat melayang) --}}
    @auth
        @include('admin.partials.assistant')

        {{-- Auto-logout + popup saat aplikasi tidak dipakai --}}
        @include('admin.partials.sesi-idle')
    @endauth

    {{-- Cari + paging 8 baris untuk semua <table data-tabel> --}}
    <script src="{{ asset('js/tabel-pintar.js') }}?v={{ @filemtime(public_path('js/tabel-pintar.js')) }}"></script>

    @yield('scripts')
    @stack('scripts')
</body>

</html>
