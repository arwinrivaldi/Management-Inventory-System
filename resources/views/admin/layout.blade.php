@php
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

    $semua = ['ADMIN', 'STAFF', 'SUPERVISOR', 'SUPERVISORPPIC', 'MANAGER'];
    $gudang = ['ADMIN', 'SUPERVISORPPIC', 'MANAGER'];

    // Satu daftar menu untuk semua role; 'roles' menentukan siapa yang melihatnya.
    $menu = [
        ['section' => 'Menu'],
        ['label' => 'Dashboard', 'icon' => 'mdi-home-outline', 'url' => url('/dashboard'), 'aktif' => ['dashboard', '*/dashboard'], 'roles' => $semua],

        ['section' => 'Transaksi'],
        ['label' => 'Material', 'icon' => 'mdi-cube-outline', 'url' => url('/admin/materials'), 'aktif' => ['admin/materials*'], 'roles' => $gudang],
        ['label' => 'Barang Masuk', 'icon' => 'mdi-tray-arrow-down', 'url' => route('admin.barang-masuk.index'), 'aktif' => ['admin/barang-masuk*', 'admin/scan/*'], 'roles' => ['ADMIN', 'SUPERVISOR', 'SUPERVISORPPIC', 'MANAGER']],
        ['label' => 'Barang Keluar', 'icon' => 'mdi-tray-arrow-up', 'url' => route('admin.barang-keluar.index'), 'aktif' => ['admin/barang-keluar*'], 'roles' => ['ADMIN', 'SUPERVISOR', 'SUPERVISORPPIC', 'MANAGER'], 'badge' => 'barang_keluar'],
        ['label' => 'Bon Permintaan', 'icon' => 'mdi-file-document-edit-outline', 'url' => route('admin.bon-permintaan.index'), 'aktif' => ['admin/bon-permintaan*'], 'roles' => $semua, 'badge' => 'bon'],
        ['label' => 'Stock Opname', 'icon' => 'mdi-clipboard-check-outline', 'url' => route('admin.stock-opname.index'), 'aktif' => ['admin/stock-opname*'], 'roles' => $gudang, 'badge' => 'opname'],

        ['section' => 'Laporan'],
        ['label' => 'Laporan Barang Masuk', 'icon' => 'mdi-file-download-outline', 'url' => route('admin.laporan.masuk'), 'aktif' => ['admin/laporan/barang-masuk*'], 'roles' => $gudang],
        ['label' => 'Laporan Barang Keluar', 'icon' => 'mdi-file-upload-outline', 'url' => route('admin.laporan.keluar'), 'aktif' => ['admin/laporan/barang-keluar*'], 'roles' => $gudang],
        ['label' => 'Kartu Stok', 'icon' => 'mdi-book-open-variant', 'url' => route('admin.kartu-stok.index'), 'aktif' => ['admin/kartu-stok*'], 'roles' => $gudang],

        ['section' => 'Master'],
        ['label' => 'Vendor', 'icon' => 'mdi-store-outline', 'url' => url('/admin/suppliers'), 'aktif' => ['admin/suppliers*'], 'roles' => $gudang],
        ['label' => 'Pegawai Plant', 'icon' => 'mdi-account-group-outline', 'url' => url('/admin/users'), 'aktif' => ['admin/users*'], 'roles' => ['ADMIN']],
    ];

    // Saring sesuai role, lalu buang judul section yang tidak punya item
    $menuTampil = [];
    $sectionTertunda = null;
    foreach ($menu as $item) {
        if (isset($item['section'])) {
            $sectionTertunda = $item;
            continue;
        }
        if (! in_array($role, $item['roles'], true)) {
            continue;
        }
        if ($sectionTertunda) {
            $menuTampil[] = $sectionTertunda;
            $sectionTertunda = null;
        }
        $item['active'] = request()->is(...$item['aktif']);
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
    @stack('styles')
</head>

<body>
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
                © {{ date('Y') }} POS Gudang Gasing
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

    @yield('scripts')
    @stack('scripts')
</body>

</html>
