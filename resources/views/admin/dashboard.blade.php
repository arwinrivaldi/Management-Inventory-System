@extends('admin.layout')

@section('title', 'Dashboard')

@php
    $role = strtoupper((string) auth()->user()->role);
    $fmt = fn ($v) => rtrim(rtrim(number_format((float) $v, 3, ',', '.'), '0'), ',');

    // Persentase bulan ini dibanding bulan lalu (untuk progress bar)
    $persen = fn (int $ini, int $lalu) => max($ini, $lalu) > 0 ? (int) round($ini / max($ini, $lalu) * 100) : 0;
    $tren = function (int $ini, int $lalu) {
        if ($lalu === 0) {
            return $ini > 0 ? 'baru bulan ini' : 'belum ada';
        }
        $selisih = (int) round(($ini - $lalu) / $lalu * 100);
        return ($selisih >= 0 ? '+' : '') . $selisih . '% vs bulan lalu';
    };

    $aksiCepat = array_values(array_filter([
        in_array($role, ['ADMIN']) ? ['Barang Masuk', 'mdi-tray-arrow-down', \App\Support\Rute::ke('barang-masuk.index')] : null,
        App\Models\BonPermintaan::userBisaBuat(auth()->user()) ? ['Bon Permintaan', 'mdi-file-document-edit-outline', App\Models\BonPermintaan::rute('index')] : null,
        App\Models\StockOpname::userBisaInput(auth()->user()) ? ['Stock Opname', 'mdi-clipboard-check-outline', \App\Support\Rute::ke('stock-opname.index')] : null,
    ]));

    $bisaLihatStok = in_array($role, ['ADMIN', 'SUPERVISORPPIC', 'MANAGER']);
@endphp

@section('content')
    <div class="row g-4">

        {{-- ============================ KOLOM KIRI ============================ --}}
        <div class="col-xl-8">

            <div class="dash-heading">
                <div>
                    <h2>Ringkasan Gudang</h2>
                    <small>Material, Barang Masuk, Barang Keluar</small>
                </div>
                @if (count($aksiCepat))
                <div class="dropdown">
                    <button class="btn btn-primary btn-round-plus" data-bs-toggle="dropdown" aria-label="Buat baru"
                        title="Buat baru">
                        <i class="mdi mdi-plus"></i>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end">
                        @foreach ($aksiCepat as [$label, $icon, $url])
                            <a class="dropdown-item" href="{{ $url }}"><i class="mdi {{ $icon }} me-2"></i>{{ $label }}</a>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>

            <div class="row g-4 mb-4">
                <div class="col-md-4">
                    <a class="stat-card" href="{{ $bisaLihatStok ? \App\Support\Rute::ke('kartu-stok.index') : '#' }}">
                        <i class="mdi mdi-dots-vertical stat-card__more"></i>
                        <span class="stat-card__icon purple"><i class="mdi mdi-cube-outline"></i></span>
                        <div class="stat-card__title">Stok Aman</div>
                        <div class="stat-card__row">
                            <span class="stat-card__value">{{ $persenAman }}%</span>
                            <span class="stat-card__meta">{{ $jumlahAman }} dari {{ $totalMaterial }} material</span>
                        </div>
                        <div class="stat-progress"><span style="width: {{ $persenAman }}%"></span></div>
                    </a>
                </div>
                <div class="col-md-4">
                    <a class="stat-card" href="{{ in_array($role, ['STAFF']) ? '#' : \App\Support\Rute::ke('barang-masuk.index') }}">
                        <i class="mdi mdi-dots-vertical stat-card__more"></i>
                        <span class="stat-card__icon yellow"><i class="mdi mdi-tray-arrow-down"></i></span>
                        <div class="stat-card__title">Barang Masuk</div>
                        <div class="stat-card__row">
                            <span class="stat-card__value">{{ $masukBulanIni }}</span>
                            <span class="stat-card__meta">{{ $tren($masukBulanIni, $masukBulanLalu) }}</span>
                        </div>
                        <div class="stat-progress"><span style="width: {{ $persen($masukBulanIni, $masukBulanLalu) }}%"></span></div>
                    </a>
                </div>
                <div class="col-md-4">
                    <a class="stat-card" href="{{ in_array($role, ['STAFF']) ? '#' : \App\Support\Rute::ke('barang-keluar.index') }}">
                        <i class="mdi mdi-dots-vertical stat-card__more"></i>
                        <span class="stat-card__icon coral"><i class="mdi mdi-tray-arrow-up"></i></span>
                        <div class="stat-card__title">Barang Keluar</div>
                        <div class="stat-card__row">
                            <span class="stat-card__value">{{ $keluarBulanIni }}</span>
                            <span class="stat-card__meta">{{ $tren($keluarBulanIni, $keluarBulanLalu) }}</span>
                        </div>
                        <div class="stat-progress"><span style="width: {{ $persen($keluarBulanIni, $keluarBulanLalu) }}%"></span></div>
                    </a>
                </div>
            </div>
            <p class="text-muted small mt-n2 mb-4">
                Angka Barang Masuk &amp; Keluar = jumlah dokumen bulan ini. Barang Keluar dihitung setelah di-approve Manager.
            </p>

            {{-- Grafik aktivitas --}}
            <div class="panel mb-4">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                    <strong>Aktivitas 7 Hari Terakhir</strong>
                    <div class="chart-legend">
                        <span style="--c: #1f9e8f">Barang Masuk</span>
                        <span style="--c: #f9a65a">Barang Keluar</span>
                        <span style="--c: #7c5cf0">Bon Permintaan</span>
                    </div>
                </div>
                <div style="height: 260px">
                    <canvas id="grafikAktivitas"></canvas>
                </div>
            </div>

            {{-- Stok menipis --}}
            <div class="dash-heading">
                <div>
                    <h2>Stok Menipis</h2>
                    <small>Material dengan stok di bawah atau sama dengan minimum</small>
                </div>
            </div>
            <div class="row g-3">
                @forelse ($menipis->take(6) as $m)
                    <div class="col-md-6">
                        <a class="fav-card" href="{{ $bisaLihatStok ? \App\Support\Rute::ke('kartu-stok.index', ['material_id' => $m->id]) : '#' }}">
                            <div>
                                <strong>{{ $m->nama_material }}</strong>
                                <small>
                                    {{ $m->no_material }}
                                    · <i class="mdi mdi-map-marker-outline"></i> {{ $m->lokasi ?: 'Lokasi belum diatur' }}
                                </small>
                            </div>
                            <span class="fav-card__pill">
                                {{ \App\Support\Qty::format($m->stok, $m->satuan) }} / {{ \App\Support\Qty::format($m->minimum_stock, $m->satuan) }} {{ $m->satuan }}
                            </span>
                        </a>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="fav-card">
                            <div>
                                <strong><i class="mdi mdi-check-circle-outline text-success"></i> Semua stok aman</strong>
                                <small>Tidak ada material di bawah minimum stok.</small>
                            </div>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- ============================ KOLOM KANAN =========================== --}}
        <div class="col-xl-4">
            <div class="panel mb-4 position-relative">
                <i class="mdi mdi-dots-vertical stat-card__more"></i>
                <strong class="d-block mb-1">Kesehatan Stok</strong>
                <small class="text-muted">Persentase material di atas minimum stok</small>

                <div class="donut-wrap">
                    <canvas id="grafikStok"></canvas>
                    <div class="donut-center">
                        <strong>{{ $persenAman }}%</strong>
                        <small>Aman</small>
                    </div>
                </div>

                <div class="donut-stats">
                    <div>
                        <small>Total Material</small>
                        <strong>{{ $totalMaterial }}</strong>
                    </div>
                    <div>
                        <small>Di Bawah Minimum</small>
                        <strong class="{{ $menipis->count() ? 'text-danger' : '' }}">{{ $menipis->count() }}</strong>
                    </div>
                </div>
            </div>

            <div class="dash-heading mb-3">
                <div>
                    <h2>Perlu Tindakan</h2>
                    <small>Pekerjaan yang menunggu Anda</small>
                </div>
            </div>

            @forelse ($tugas as $t)
                <a class="task-card {{ $t['warna'] }}" href="{{ $t['url'] }}">
                    <i class="mdi {{ $t['icon'] }} main"></i>
                    <div>
                        <strong>{{ $t['label'] }}</strong>
                        <small>{{ $t['keterangan'] }}</small>
                    </div>
                    <span class="count">{{ $t['jumlah'] }}</span>
                </a>
            @empty
                <div class="task-card teal">
                    <i class="mdi mdi-check-decagram-outline main"></i>
                    <div>
                        <strong>Semua beres</strong>
                        <small>Tidak ada dokumen yang menunggu Anda.</small>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (function() {
            if (!window.Chart) return;

            const font = { family: 'Poppins, system-ui, sans-serif', size: 12 };
            Chart.defaults.font = font;
            Chart.defaults.color = '#8a94a6';

            const data = @json($grafik);

            // Tampilkan angka di atas batang tertinggi tiap seri, seperti label pada desain.
            const labelPuncak = {
                id: 'labelPuncak',
                afterDatasetsDraw(chart) {
                    const { ctx } = chart;
                    chart.data.datasets.forEach((ds, i) => {
                        const max = Math.max(...ds.data);
                        if (max <= 0) return;
                        const idx = ds.data.indexOf(max);
                        const bar = chart.getDatasetMeta(i).data[idx];
                        if (!bar) return;
                        ctx.save();
                        ctx.font = '600 12px Poppins, sans-serif';
                        ctx.fillStyle = '#1f2a37';
                        ctx.textAlign = 'center';
                        ctx.fillText(max, bar.x, bar.y - 8);
                        ctx.restore();
                    });
                }
            };

            new Chart(document.getElementById('grafikAktivitas'), {
                type: 'bar',
                data: {
                    labels: data.label,
                    datasets: [
                        { label: 'Barang Masuk', data: data.masuk, backgroundColor: '#1f9e8f' },
                        { label: 'Barang Keluar', data: data.keluar, backgroundColor: '#f9a65a' },
                        { label: 'Bon Permintaan', data: data.bon, backgroundColor: '#7c5cf0' },
                    ].map(ds => ({ ...ds, borderRadius: 6, borderSkipped: false, maxBarThickness: 14, categoryPercentage: .6, barPercentage: .8 }))
                },
                options: {
                    maintainAspectRatio: false,
                    layout: { padding: { top: 20 } },
                    plugins: {
                        legend: { display: false },
                        tooltip: { backgroundColor: '#1f2a37', padding: 10, cornerRadius: 10 }
                    },
                    scales: {
                        x: { grid: { display: false }, border: { display: false } },
                        y: {
                            beginAtZero: true,
                            ticks: { precision: 0 },
                            grid: { color: '#eef0f4' },
                            border: { display: false }
                        }
                    }
                },
                plugins: [labelPuncak]
            });

            new Chart(document.getElementById('grafikStok'), {
                type: 'doughnut',
                data: {
                    labels: ['Aman', 'Di bawah minimum'],
                    datasets: [{
                        data: [{{ $jumlahAman }}, {{ $menipis->count() }}],
                        backgroundColor: ['#f9b84a', '#f2766b'],
                        borderWidth: 0,
                        borderRadius: 20,
                        spacing: 2
                    }]
                },
                options: {
                    cutout: '78%',
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } }
                }
            });
        })();
    </script>
@endpush
