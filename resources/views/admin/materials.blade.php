
@extends('admin.layout')

@section('content')

    {{-- NOTIFIKASI SUKSES --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- NOTIFIKASI VALIDASI --}}
    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="col-lg-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body position-relative">

                <button type="button"
                    class="btn btn-gradient-info btn-fw float-end"
                    data-bs-toggle="modal"
                    data-bs-target="#modalMaterial">
                    <b>(+)</b> Tambah Material
                </button>

                <h4 class="card-title">Data Material Table</h4>
                <p class="card-description">
                    Tambahkan Material dengan sesuai
                </p>

                {{-- ================================================= --}}
                {{-- MODAL TAMBAH MATERIAL --}}
                {{-- ================================================= --}}

                <div class="modal fade" id="modalMaterial" tabindex="-1">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">

                            <form action="{{ \App\Support\Rute::ke('materials.store') }}" method="POST">
                                @csrf

                                <div class="modal-header">
                                    <h5 class="modal-title">Tambah Material</h5>
                                    <button type="button" class="close" data-bs-dismiss="modal">X</button>
                                </div>

                                <div class="modal-body">

                                    <label>No Material</label>
                                    <input type="text" name="no_material"
                                        class="form-control" required>

                                    <br>

                                    <label>Nama Material</label>
                                    <input type="text" name="nama_material"
                                        class="form-control" required>

                                    <br>

                                    <label>Kategori</label>
                                    <input type="text" name="kategori"
                                        class="form-control">

                                    <br>

                                    <label>Lokasi</label>
                                    <input type="text" name="lokasi" list="daftarLokasi" maxlength="255"
                                        value="{{ old('lokasi') }}"
                                        placeholder="Pilih lokasi yang ada atau ketik lokasi baru"
                                        class="form-control">

                                    <br>

                                    {{-- UOM TAMBAH MATERIAL --}}
                                    <label>UOM / Satuan</label>
                                    <select name="satuan" class="form-control" required>
                                        <option value="">-- Pilih Satuan --</option>

                                        @foreach (['KG', 'LITER', 'M3', 'TON', 'PCS', 'UNIT', 'BATANG', 'SAK', 'METER', 'BOX'] as $satuan)
                                            <option value="{{ $satuan }}">
                                                {{ $satuan }}
                                            </option>
                                        @endforeach
                                    </select>

                                    <br>

                                    <label>Minimum Stock</label>
                                    <input type="number" name="minimum_stock"
                                        class="form-control"
                                        step="0.001" min="0" required>

                                </div>

                                <div class="modal-footer">
                                    <button type="submit"
                                        class="btn btn-gradient-success btn-fw">
                                        Simpan
                                    </button>
                                </div>

                            </form>
                        </div>
                    </div>
                </div>

                {{-- Saran lokasi untuk form tambah & edit --}}
                <datalist id="daftarLokasi">
                    @foreach ($daftarLokasi as $lok)
                        <option value="{{ $lok }}"></option>
                    @endforeach
                </datalist>

                @if ($errors->any())
                    <div class="alert alert-danger mt-3">
                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                {{-- ================================================= --}}
                {{-- TABEL MATERIAL --}}
                {{-- ================================================= --}}

                <div class="table-responsive mt-3">
                    <table class="table table-bordered table-hover align-middle text-nowrap"
                        data-tabel data-placeholder="Cari no / nama / kategori / lokasi...">

                        <thead class="table-light">
                            <tr>
                                <th width="10px">No</th>
                                <th>No Material</th>
                                <th>Nama Material</th>
                                <th>Kategori</th>
                                <th>Lokasi/Tempat</th>
                                <th class="text-end">Minimum Stock</th>
                                <th class="text-end">Stock</th>
                                <th>UOM</th>
                                <th class="text-center">QR Code</th>
                                <th width="50px">Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($materials as $m)

                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $m->no_material }}</td>
                                    <td>{{ $m->nama_material }}</td>
                                    <td>{{ $m->kategori }}</td>
                                    <td>{{ $m->lokasi }}</td>
                                    <td class="text-end">{{ \App\Support\Qty::format($m->minimum_stock, $m->satuan) }}</td>
                                    <td class="text-end">{{ \App\Support\Qty::format($m->stok, $m->satuan) }}</td>

                                    {{-- UOM DARI MASTER MATERIAL --}}
                                    <td>{{ $m->satuan ?? '-' }}</td>

                                    {{-- QR per material (isi: MAT-{no_material}), bisa di-scan di Barang Keluar --}}
                                    <td class="text-center">
                                        <div class="qr-material d-inline-flex align-items-center gap-2"
                                            data-kode="{{ $m->kodeQr() }}"
                                            data-nama="{{ $m->nama_material }}"
                                            data-no="{{ $m->no_material }}"
                                            data-lokasi="{{ $m->lokasi }}"
                                            data-satuan="{{ $m->satuan }}">
                                            {{-- SVG disimpan tersembunyi, ditampilkan di modal saat tombol diklik --}}
                                            <template class="qr-material__svg">
                                                {!! QrCode::size(260)->margin(0)->errorCorrection('M')->generate($m->kodeQr()) !!}
                                            </template>
                                            <button type="button" class="btn btn-sm btn-outline-primary btn-lihat-qr"
                                                title="Lihat QR {{ $m->no_material }}">
                                                <i class="mdi mdi-qrcode"></i> QR
                                            </button>
                                        </div>
                                    </td>

                                    <td>
                                        <button type="button"
                                            class="btn btn-gradient-warning btn-rounded btn-icon-text"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modaleditMaterial{{ $m->id }}">
                                            <i class="bi bi-clipboard-minus"></i>
                                        </button>

                                        <form action="{{ \App\Support\Rute::ke('materials.destroy', $m->id) }}"
                                            method="POST"
                                            class="delete-form"
                                            style="display:inline-block;"
                                            data-konfirmasi="hapus" data-judul="Hapus material?"
                                            data-pesan="Material {{ $m->no_material }} - {{ $m->nama_material }} akan dihapus permanen."
                                            data-info="Tindakan ini tidak bisa dibatalkan.">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                class="btn btn-gradient-danger btn-rounded btn-icon-text btn-delete">
                                                <i class="bi bi-trash"></i>
                                            </button>

                                        </form>
                                    </td>
                                </tr>

                            @empty
                                <tr>
                                    <td colspan="10" class="text-center">
                                        Belum ada data material.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>

                {{-- ================================================= --}}
                {{-- MODAL EDIT MATERIAL --}}
                {{-- Diletakkan di luar tbody --}}
                {{-- ================================================= --}}

                @foreach ($materials as $m)

                    <div class="modal fade"
                        id="modaleditMaterial{{ $m->id }}"
                        tabindex="-1"
                        aria-labelledby="editMaterialModalLabel{{ $m->id }}"
                        aria-hidden="true">

                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">

                                <form action="{{ \App\Support\Rute::ke('materials.update', $m->id) }}"
                                    method="POST">

                                    @csrf
                                    @method('PUT')

                                    <div class="modal-header">
                                        <h5 class="modal-title">
                                            Edit Material
                                        </h5>

                                        <button type="button"
                                            class="close"
                                            data-bs-dismiss="modal">
                                            X
                                        </button>
                                    </div>

                                    <div class="modal-body">

                                        <label>No Material</label>
                                        <input type="text"
                                            name="no_material"
                                            value="{{ $m->no_material }}"
                                            class="form-control"
                                            required>

                                        <br>

                                        <label>Nama Material</label>
                                        <input type="text"
                                            name="nama_material"
                                            value="{{ $m->nama_material }}"
                                            class="form-control"
                                            required>

                                        <br>

                                        <label>Kategori</label>
                                        <input type="text"
                                            name="kategori"
                                            value="{{ $m->kategori }}"
                                            class="form-control">

                                        <br>

                                        {{-- UOM EDIT MATERIAL --}}
                                        <label>UOM / Satuan</label>

                                        <select name="satuan"
                                            class="form-control"
                                            required>

                                            <option value="">
                                                -- Pilih Satuan --
                                            </option>

                                            @foreach (['KG', 'LITER', 'M3', 'TON', 'PCS', 'UNIT', 'BATANG', 'SAK', 'METER', 'BOX'] as $satuan)

                                                <option value="{{ $satuan }}"
                                                    {{ old('satuan', $m->satuan) == $satuan ? 'selected' : '' }}>
                                                    {{ $satuan }}
                                                </option>

                                            @endforeach

                                        </select>

                                        <br>

                                        <label>Lokasi</label>
                                        <input type="text"
                                            name="lokasi"
                                            list="daftarLokasi"
                                            maxlength="255"
                                            value="{{ $m->lokasi }}"
                                            placeholder="Pilih lokasi yang ada atau ketik lokasi baru"
                                            class="form-control">

                                        <br>

                                        <label>Stock</label>
                                        <input type="number"
                                            name="stok"
                                            value="{{ (float) $m->stok }}"
                                            class="form-control"
                                            step="0.001"
                                            min="0"
                                            required>

                                        <br>

                                        <label>Minimum Stock</label>
                                        <input type="number"
                                            name="minimum_stock"
                                            value="{{ (float) $m->minimum_stock }}"
                                            class="form-control"
                                            step="0.001"
                                            min="0"
                                            required>

                                    </div>

                                    <div class="modal-footer">
                                        <button type="submit"
                                            class="btn btn-gradient-success btn-fw">
                                            Simpan
                                        </button>
                                    </div>

                                </form>

                            </div>
                        </div>
                    </div>

                @endforeach

                {{-- Modal QR Material (satu modal, isinya diganti sesuai material yang diklik) --}}
                <div class="modal fade" id="modalQrMaterial" tabindex="-1" aria-labelledby="judulQrMaterial" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-sm">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="judulQrMaterial">QR Code Material</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                            </div>
                            <div class="modal-body text-center">
                                <div class="qr-modal__gambar mx-auto mb-3"></div>
                                <h5 class="fw-bold mb-1 qr-modal__nama"></h5>
                                <div class="text-muted small qr-modal__no"></div>
                                <div class="text-muted small qr-modal__lokasi"></div>
                                <span class="badge bg-light text-dark mt-2 font-monospace qr-modal__kode"></span>
                                <p class="small text-muted mt-3 mb-0">
                                    Scan QR ini di menu <strong>Barang Keluar</strong> untuk mengisi material dan satuan.
                                </p>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Tutup</button>
                                <button type="button" class="btn btn-primary btn-unduh-qr">
                                    <i class="mdi mdi-download"></i> Unduh PNG
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

@endsection

@push('scripts')
    <script>
        /*
         * Unduh label QR material sebagai PNG (QR + nama, no material, lokasi).
         * QR dibuat server dalam SVG; di sini digambar ulang ke canvas agar bisa disimpan/cetak.
         */
        (function () {
            const LEBAR = 600, TINGGI = 820, QR = 440;

            function bungkusTeks(ctx, teks, maksLebar) {
                const kata = String(teks).split(/\s+/);
                const baris = [];
                let kini = '';
                kata.forEach((k) => {
                    const coba = kini ? kini + ' ' + k : k;
                    if (ctx.measureText(coba).width > maksLebar && kini) {
                        baris.push(kini);
                        kini = k;
                    } else {
                        kini = coba;
                    }
                });
                if (kini) baris.push(kini);
                return baris.slice(0, 2);
            }

            function muatSvg(svgEl) {
                const salinan = svgEl.cloneNode(true);
                salinan.setAttribute('xmlns', 'http://www.w3.org/2000/svg');
                salinan.setAttribute('width', QR);
                salinan.setAttribute('height', QR);
                const data = 'data:image/svg+xml;charset=utf-8,' + encodeURIComponent(new XMLSerializer().serializeToString(salinan));
                return new Promise((ok, gagal) => {
                    const img = new Image();
                    img.onload = () => ok(img);
                    img.onerror = gagal;
                    img.src = data;
                });
            }

            const svgDari = (box) => box.querySelector('template.qr-material__svg').content.querySelector('svg');

            async function buatLabel(box) {
                const d = box.dataset;
                const img = await muatSvg(svgDari(box));

                const canvas = document.createElement('canvas');
                canvas.width = LEBAR;
                canvas.height = TINGGI;
                const ctx = canvas.getContext('2d');

                ctx.fillStyle = '#ffffff';
                ctx.fillRect(0, 0, LEBAR, TINGGI);
                ctx.strokeStyle = '#1f9e8f';
                ctx.lineWidth = 6;
                ctx.strokeRect(3, 3, LEBAR - 6, TINGGI - 6);

                ctx.fillStyle = '#1f9e8f';
                ctx.fillRect(3, 3, LEBAR - 6, 64);
                ctx.fillStyle = '#ffffff';
                ctx.textAlign = 'center';
                ctx.font = 'bold 26px Poppins, Arial, sans-serif';
                ctx.fillText('POS GUDANG GASING', LEBAR / 2, 46);

                ctx.imageSmoothingEnabled = false;
                ctx.drawImage(img, (LEBAR - QR) / 2, 92, QR, QR);

                ctx.fillStyle = '#1f2a37';
                ctx.font = 'bold 32px Poppins, Arial, sans-serif';
                let y = 590;
                bungkusTeks(ctx, d.nama, LEBAR - 60).forEach((b) => { ctx.fillText(b, LEBAR / 2, y); y += 40; });

                ctx.font = '24px Poppins, Arial, sans-serif';
                ctx.fillStyle = '#4b5563';
                ctx.fillText('No Material: ' + d.no + (d.satuan ? '  •  ' + d.satuan : ''), LEBAR / 2, y + 6);
                ctx.fillText('Lokasi: ' + (d.lokasi || '-'), LEBAR / 2, y + 42);

                ctx.font = '18px monospace';
                ctx.fillStyle = '#8a94a6';
                ctx.fillText(d.kode, LEBAR / 2, TINGGI - 22);

                return canvas;
            }

            // Tombol "QR" di tabel -> tampilkan modal berisi QR material tsb.
            const modalEl = document.getElementById('modalQrMaterial');
            let boxAktif = null;

            document.addEventListener('click', (e) => {
                const tombol = e.target.closest('.btn-lihat-qr');
                if (!tombol) return;

                boxAktif = tombol.closest('.qr-material');
                const d = boxAktif.dataset;
                const wadah = modalEl.querySelector('.qr-modal__gambar');
                wadah.replaceChildren(svgDari(boxAktif).cloneNode(true));
                modalEl.querySelector('.qr-modal__nama').textContent = d.nama;
                modalEl.querySelector('.qr-modal__no').textContent = 'No Material: ' + d.no + (d.satuan ? ' • ' + d.satuan : '');
                modalEl.querySelector('.qr-modal__lokasi').textContent = 'Lokasi: ' + (d.lokasi || '-');
                modalEl.querySelector('.qr-modal__kode').textContent = d.kode;
                bootstrap.Modal.getOrCreateInstance(modalEl).show();
            });

            // Tombol "Unduh PNG" di dalam modal
            modalEl.querySelector('.btn-unduh-qr').addEventListener('click', async (e) => {
                const tombol = e.currentTarget;
                const box = boxAktif;
                if (!box) return;
                tombol.disabled = true;
                try {
                    const canvas = await buatLabel(box);
                    const link = document.createElement('a');
                    const namaFile = ('QR-' + box.dataset.no + '-' + box.dataset.nama)
                        .replace(/[^\w\-]+/g, '-').replace(/-+/g, '-').replace(/-$/, '');
                    link.download = namaFile + '.png';
                    link.href = canvas.toDataURL('image/png');
                    document.body.appendChild(link);
                    link.click();
                    link.remove();
                } catch (err) {
                    console.error(err);
                    Swal.fire({ icon: 'error', title: 'Gagal!', text: 'QR Code gagal diunduh. Coba lagi.', confirmButtonColor: '#f2766b' });
                } finally {
                    tombol.disabled = false;
                }
            });
        })();
    </script>
@endpush

