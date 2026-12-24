@extends('admin.layout')

@php
    use App\Support\Rute;

    $ukuran = function ($b) {
        if ($b === null) return '-';
        if ($b < 1024) return $b . ' B';
        if ($b < 1048576) return number_format($b / 1024, 0, ',', '.') . ' KB';
        return number_format($b / 1048576, 1, ',', '.') . ' MB';
    };
    $ikonFile = ['pdf' => 'mdi-file-pdf-box', 'docx' => 'mdi-file-word-box', 'txt' => 'mdi-file-document-outline'];
    $statusInfo = [
        'siap' => ['Siap dipakai', 'bg-success', 'mdi-check-circle'],
        'chunk' => ['Belum embedding', 'bg-warning text-dark', 'mdi-progress-alert'],
        'pending' => ['Menunggu proses', 'bg-secondary', 'mdi-clock-outline'],
        'gagal' => ['Gagal', 'bg-danger', 'mdi-alert-circle'],
    ];
@endphp

@section('content')
    <div class="col-12 grid-margin">
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
            <div>
                <p class="text-muted mb-0"><i class="mdi mdi-brain text-primary"></i>
                    Basis pengetahuan untuk Asisten AI. Dokumen (SOP, panduan, manual) dipecah menjadi potongan teks
                    lalu dibuat embedding, sehingga asisten bisa menjawab berdasarkan isi dokumen.
                </p>
            </div>
        </div>

        @unless ($apiAktif)
            <div class="alert alert-warning d-flex gap-2">
                <i class="mdi mdi-key-alert-outline fs-5 lh-1"></i>
                <div><strong>API key SumoPod belum diisi.</strong> Dokumen tetap bisa diunggah, tetapi embedding baru bisa
                    dibuat setelah <code>SUMOPOD_API_KEY</code> diisi di <code>.env</code>.</div>
            </div>
        @endunless

        {{-- Statistik --}}
        <div class="rag-stats mb-4">
            <div class="rag-stat"><span class="rag-stat__ikon teal"><i class="mdi mdi-file-multiple-outline"></i></span>
                <div><small>Total dokumen</small><strong>{{ $statistik['total'] }}</strong></div></div>
            <div class="rag-stat"><span class="rag-stat__ikon hijau"><i class="mdi mdi-check-decagram-outline"></i></span>
                <div><small>Siap dipakai</small><strong>{{ $statistik['siap'] }}</strong></div></div>
            <div class="rag-stat"><span class="rag-stat__ikon ungu"><i class="mdi mdi-puzzle-outline"></i></span>
                <div><small>Chunk ter-embedding</small><strong>{{ number_format($statistik['chunk'], 0, ',', '.') }}</strong></div></div>
            <div class="rag-stat"><span class="rag-stat__ikon merah"><i class="mdi mdi-alert-outline"></i></span>
                <div><small>Gagal diproses</small><strong>{{ $statistik['gagal'] }}</strong></div></div>
        </div>

        <div class="row g-4">
            {{-- ================= UNGGAH ================= --}}
            <div class="col-lg-5">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title mb-3"><i class="mdi mdi-cloud-upload-outline"></i> Unggah Dokumen</h5>

                        <form id="formRag" novalidate>
                            <label class="rag-drop" id="ragDrop" for="ragFile">
                                <input type="file" id="ragFile" name="file" accept=".pdf,.docx,.txt" hidden>
                                <div class="rag-drop__kosong">
                                    <i class="mdi mdi-file-upload-outline"></i>
                                    <strong>Tarik & lepas file di sini</strong>
                                    <span>atau <u>klik untuk memilih</u></span>
                                    <small>PDF, DOCX, TXT &middot; maks {{ $maksKb / 1024 }} MB</small>
                                </div>
                                <div class="rag-drop__file d-none">
                                    <i class="mdi mdi-file-document-outline" id="ragFileIkon"></i>
                                    <div class="text-truncate">
                                        <strong id="ragFileNama" class="d-block text-truncate"></strong>
                                        <small id="ragFileUkuran" class="text-muted"></small>
                                    </div>
                                    <button type="button" class="btn btn-sm btn-light ms-auto" id="ragFileHapus" title="Ganti file">
                                        <i class="mdi mdi-close"></i>
                                    </button>
                                </div>
                            </label>

                            <div class="mb-3 mt-3">
                                <label class="form-label" for="ragJudul">Judul dokumen <span class="text-danger">*</span></label>
                                <input type="text" id="ragJudul" name="title" class="form-control" maxlength="255"
                                    placeholder="mis. SOP Penerimaan Barang">
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="ragKategori">Kategori</label>
                                <select id="ragKategori" name="category" class="form-select">
                                    <option value="">-- Tanpa kategori --</option>
                                    @foreach ($kategori as $k)
                                        <option value="{{ $k }}">{{ $k }}</option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Progres 3 langkah --}}
                            <ol class="rag-langkah d-none" id="ragLangkah">
                                <li data-langkah="unggah"><span class="rag-langkah__ikon"></span>
                                    <div><strong>Mengunggah file</strong><small class="rag-langkah__info"></small>
                                        <div class="progress mt-1"><div class="progress-bar" id="ragProgres" style="width:0%"></div></div></div></li>
                                <li data-langkah="chunk"><span class="rag-langkah__ikon"></span>
                                    <div><strong>Ekstrak teks & chunking</strong><small class="rag-langkah__info"></small></div></li>
                                <li data-langkah="embed"><span class="rag-langkah__ikon"></span>
                                    <div><strong>Membuat embedding</strong><small class="rag-langkah__info"></small></div></li>
                            </ol>

                            <button type="submit" class="btn btn-primary w-100" id="ragKirim">
                                <i class="mdi mdi-rocket-launch-outline"></i> Unggah & Proses
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            {{-- ================= UJI PENCARIAN ================= --}}
            <div class="col-lg-7">
                <div class="card h-100">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title mb-1"><i class="mdi mdi-text-search"></i> Uji Pencarian</h5>
                        <p class="text-muted small mb-3">Coba pertanyaan untuk melihat potongan dokumen mana yang akan
                            dipakai asisten sebagai sumber jawaban.</p>
                        <form id="formUji" class="d-flex gap-2 mb-3">
                            <input type="text" id="ujiQuery" class="form-control" maxlength="2000"
                                placeholder="mis. Bagaimana prosedur penerimaan barang?">
                            <button class="btn btn-outline-primary text-nowrap" id="ujiKirim">
                                <i class="mdi mdi-magnify"></i> Cari
                            </button>
                        </form>
                        <div id="ujiHasil" class="rag-uji flex-grow-1">
                            <div class="rag-uji__kosong">
                                <i class="mdi mdi-lightbulb-on-outline"></i>
                                <span>Hasil pencarian akan tampil di sini beserta skor kemiripannya.</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ================= DAFTAR DOKUMEN ================= --}}
        <div class="card mt-4">
            <div class="card-body">
                <h5 class="card-title mb-3"><i class="mdi mdi-folder-text-outline"></i> Daftar Dokumen</h5>
                <div class="table-responsive">
                    <table class="table table-hover align-middle" data-tabel
                        data-placeholder="Cari judul / kategori / status / pengunggah...">
                        <thead class="table-dark">
                            <tr>
                                <th>Dokumen</th>
                                <th>Kategori</th>
                                <th>Status</th>
                                <th class="text-center">Chunk</th>
                                <th>Diunggah</th>
                                <th class="text-end" style="width: 190px">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($documents as $d)
                                @php [$label, $kelas, $ikon] = $statusInfo[$d->status_tampil]; @endphp
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <i class="mdi {{ $ikonFile[$d->file_type] ?? 'mdi-file-outline' }} rag-ikon rag-ikon--{{ $d->file_type }}"></i>
                                            <div>
                                                <strong class="d-block">{{ $d->title }}</strong>
                                                <small class="text-muted text-uppercase">{{ $d->file_type }} &middot; {{ $ukuran($d->ukuran) }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        @if ($d->category)
                                            <span class="badge rag-kategori">{{ $d->category }}</span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td><span class="badge {{ $kelas }}"><i class="mdi {{ $ikon }}"></i> {{ $label }}</span></td>
                                    <td class="text-center">
                                        <span class="fw-semibold">{{ $d->chunks_embedded_count }}</span>
                                        <span class="text-muted">/ {{ $d->chunks_count }}</span>
                                    </td>
                                    <td>
                                        {{ $d->uploader->name ?? '-' }}
                                        <small class="d-block text-muted">{{ $d->created_at?->format('d/m/Y H:i') }}</small>
                                    </td>
                                    <td class="text-end text-nowrap">
                                        <button type="button" class="btn btn-sm btn-outline-primary btn-lihat" title="Lihat isi chunk"
                                            data-url="{{ Rute::ke('dokumen-rag.chunks', $d->id) }}" @disabled($d->chunks_count === 0)>
                                            <i class="mdi mdi-eye-outline"></i>
                                        </button>
                                        <a class="btn btn-sm btn-outline-secondary" title="Unduh file asli"
                                            href="{{ Rute::ke('dokumen-rag.unduh', $d->id) }}">
                                            <i class="mdi mdi-download"></i>
                                        </a>
                                        <button type="button" class="btn btn-sm btn-outline-warning btn-proses" title="Proses ulang (chunk + embedding)"
                                            data-id="{{ $d->id }}" data-judul="{{ $d->title }}"
                                            data-lewati-chunk="{{ $d->status_tampil === 'chunk' ? '1' : '0' }}">
                                            <i class="mdi mdi-refresh"></i>
                                        </button>
                                        <form method="POST" action="{{ Rute::ke('dokumen-rag.destroy', $d->id) }}" class="d-inline"
                                            data-konfirmasi="hapus" data-judul="Hapus dokumen?"
                                            data-pesan="Dokumen &quot;{{ $d->title }}&quot; beserta {{ $d->chunks_count }} chunk-nya akan dihapus."
                                            data-info="Asisten tidak akan lagi memakai isi dokumen ini.">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger" title="Hapus"><i class="mdi mdi-trash-can-outline"></i></button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">
                                        <i class="mdi mdi-folder-open-outline fs-3 d-block"></i>
                                        Belum ada dokumen. Unggah SOP atau panduan pertama Anda.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal isi chunk --}}
    <div class="modal fade" id="modalChunk" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="mdi mdi-puzzle-outline"></i> <span id="chunkJudul">Isi dokumen</span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body" id="chunkIsi"></div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        (function () {
            const URL = {
                store: @json(Rute::ke('dokumen-rag.store')),
                chunk: @json(Rute::ke('dokumen-rag.chunk', '__ID__')),
                embed: @json(Rute::ke('dokumen-rag.embed', '__ID__')),
                uji: @json(Rute::ke('dokumen-rag.uji')),
            };
            const TOKEN = @json(csrf_token());
            const MAKS = {{ $maksKb }} * 1024;
            const IKON = { pdf: 'mdi-file-pdf-box', docx: 'mdi-file-word-box', txt: 'mdi-file-document-outline' };

            const $ = (s, el = document) => el.querySelector(s);
            const esc = (s) => String(s ?? '').replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
            const ukuran = (b) => b < 1048576 ? Math.round(b / 1024) + ' KB' : (b / 1048576).toFixed(1).replace('.', ',') + ' MB';
            const swal = (opsi) => Swal.fire(Object.assign({ confirmButtonColor: '#1f9e8f' }, opsi));

            async function postJson(url, body) {
                const res = await fetch(url, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': TOKEN, 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest',
                        ...(body ? { 'Content-Type': 'application/json' } : {}) },
                    body: body ? JSON.stringify(body) : null,
                });
                const data = await res.json().catch(() => ({}));
                if (res.status === 401 && window.sesiBerakhir) window.sesiBerakhir();
                if (!res.ok || data.ok === false) {
                    throw new Error(data.pesan || (data.errors ? Object.values(data.errors).flat()[0] : null)
                        || data.message || 'Terjadi kesalahan (' + res.status + ').');
                }
                return data;
            }

            // ---------------- Pilih file / drag & drop ----------------
            const drop = $('#ragDrop'), input = $('#ragFile'), judul = $('#ragJudul');
            let file = null, judulOtomatis = true;

            judul.addEventListener('input', () => (judulOtomatis = judul.value.trim() === ''));

            function setFile(f) {
                if (f) {
                    const ext = f.name.split('.').pop().toLowerCase();
                    if (!IKON[ext]) return swal({ icon: 'warning', title: 'Format tidak didukung', text: 'Pilih file PDF, DOCX, atau TXT.' });
                    if (f.size > MAKS) return swal({ icon: 'warning', title: 'File terlalu besar', text: 'Ukuran maksimal ' + ukuran(MAKS) + '.' });
                    $('#ragFileIkon').className = 'mdi ' + IKON[ext] + ' rag-ikon rag-ikon--' + ext;
                    $('#ragFileNama').textContent = f.name;
                    $('#ragFileUkuran').textContent = ukuran(f.size);
                    if (judulOtomatis) {
                        judul.value = f.name.replace(/\.[^.]+$/, '').replace(/[_-]+/g, ' ').replace(/\s+/g, ' ').trim();
                    }
                }
                file = f || null;
                if (!f) input.value = '';
                $('.rag-drop__kosong', drop).classList.toggle('d-none', !!file);
                $('.rag-drop__file', drop).classList.toggle('d-none', !file);
                drop.classList.toggle('rag-drop--ada', !!file);
            }

            input.addEventListener('change', () => setFile(input.files[0]));
            $('#ragFileHapus').addEventListener('click', (e) => { e.preventDefault(); setFile(null); if (judulOtomatis) judul.value = ''; });
            ['dragenter', 'dragover'].forEach(ev => drop.addEventListener(ev, (e) => { e.preventDefault(); drop.classList.add('rag-drop--aktif'); }));
            ['dragleave', 'drop'].forEach(ev => drop.addEventListener(ev, (e) => { e.preventDefault(); drop.classList.remove('rag-drop--aktif'); }));
            drop.addEventListener('drop', (e) => e.dataTransfer.files[0] && setFile(e.dataTransfer.files[0]));

            // ---------------- Progres langkah ----------------
            const langkah = $('#ragLangkah');
            let wadahLangkah = langkah; // daftar langkah di form, atau di popup "Proses ulang"
            function tandai(nama, status, info) {
                const li = $(`[data-langkah="${nama}"]`, wadahLangkah);
                if (!li) return;
                li.className = status; // '' | aktif | selesai | gagal
                if (info !== undefined) $('.rag-langkah__info', li).textContent = info;
            }
            function resetLangkah() {
                langkah.classList.remove('d-none');
                ['unggah', 'chunk', 'embed'].forEach(n => tandai(n, '', ''));
                $('#ragProgres').style.width = '0%';
            }

            function unggah(fd) {
                return new Promise((resolve, reject) => {
                    const xhr = new XMLHttpRequest();
                    xhr.open('POST', URL.store);
                    xhr.setRequestHeader('X-CSRF-TOKEN', TOKEN);
                    xhr.setRequestHeader('Accept', 'application/json');
                    xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
                    xhr.upload.onprogress = (e) => {
                        if (!e.lengthComputable) return;
                        const p = Math.round(e.loaded / e.total * 100);
                        $('#ragProgres').style.width = p + '%';
                        tandai('unggah', 'aktif', p + '%');
                    };
                    xhr.onload = () => {
                        let data = {};
                        try { data = JSON.parse(xhr.responseText); } catch (e) {}
                        if (xhr.status === 401 && window.sesiBerakhir) window.sesiBerakhir();
                        if (xhr.status >= 200 && xhr.status < 300 && data.ok) return resolve(data);
                        reject(new Error(data.pesan || (data.errors ? Object.values(data.errors).flat()[0] : null)
                            || (xhr.status === 413 ? 'File melebihi batas ukuran upload server.' : 'Unggah gagal (' + xhr.status + ').')));
                    };
                    xhr.onerror = () => reject(new Error('Koneksi terputus saat mengunggah.'));
                    xhr.send(fd);
                });
            }

            // Langkah 2 & 3 (dipakai juga oleh tombol "Proses ulang")
            async function proses(id, lewatiChunk) {
                if (!lewatiChunk) {
                    tandai('chunk', 'aktif', 'Membaca isi dokumen...');
                    const c = await postJson(URL.chunk.replace('__ID__', id)).catch(e => { tandai('chunk', 'gagal', e.message); throw e; });
                    tandai('chunk', 'selesai', c.total_chunk + ' chunk');
                } else {
                    tandai('chunk', 'selesai', 'sudah ada');
                }
                tandai('embed', 'aktif', 'Menghubungi layanan AI... (bisa beberapa saat)');
                const em = await postJson(URL.embed.replace('__ID__', id)).catch(e => { tandai('embed', 'gagal', e.message); throw e; });
                tandai('embed', 'selesai', em.total_embedding + ' embedding');
                return em;
            }

            const kirim = $('#ragKirim');
            function sibuk(ya) {
                kirim.disabled = ya;
                kirim.innerHTML = ya
                    ? '<span class="spinner-border spinner-border-sm me-2"></span> Memproses...'
                    : '<i class="mdi mdi-rocket-launch-outline"></i> Unggah & Proses';
                document.querySelectorAll('.btn-proses').forEach(b => (b.disabled = ya));
            }

            let sedangProses = false;
            window.addEventListener('beforeunload', (e) => { if (sedangProses) { e.preventDefault(); e.returnValue = ''; } });

            $('#formRag').addEventListener('submit', async (e) => {
                e.preventDefault();
                if (!file) return swal({ icon: 'info', title: 'Belum ada file', text: 'Pilih atau tarik file dokumen terlebih dahulu.' });
                if (!judul.value.trim()) { judul.focus(); return swal({ icon: 'info', title: 'Judul wajib diisi' }); }

                const fd = new FormData();
                fd.append('file', file);
                fd.append('title', judul.value.trim());
                fd.append('category', $('#ragKategori').value);

                sibuk(true); sedangProses = true; resetLangkah();
                let id = null;
                try {
                    tandai('unggah', 'aktif', '0%');
                    const up = await unggah(fd).catch(err => { tandai('unggah', 'gagal', err.message); throw err; });
                    id = up.id;
                    tandai('unggah', 'selesai', 'Selesai');
                    const hasil = await proses(id, false);
                    sedangProses = false;
                    await swal({ icon: 'success', title: 'Dokumen siap dipakai!', text: hasil.pesan });
                    location.reload();
                } catch (err) {
                    sedangProses = false;
                    await swal({ icon: 'error', title: 'Proses gagal', text: err.message,
                        footer: id ? 'File sudah tersimpan. Perbaiki penyebabnya lalu klik tombol <i class="mdi mdi-refresh mx-1"></i> Proses ulang di daftar dokumen.' : '' });
                    if (id) location.reload();
                } finally {
                    sibuk(false);
                }
            });

            // ---------------- Proses ulang ----------------
            document.querySelectorAll('.btn-proses').forEach(btn => btn.addEventListener('click', async () => {
                const ok = await window.konfirmasi({
                    tipe: 'approve', judul: 'Proses ulang dokumen?', tombol: 'Ya, proses',
                    pesan: `"${btn.dataset.judul}" akan diekstrak ulang dan dibuat embedding baru.`,
                    info: 'Chunk lama diganti. Proses ini memanggil API embedding.',
                });
                if (!ok) return;

                Swal.fire({
                    title: 'Memproses dokumen...',
                    html: '<ol class="rag-langkah text-start mb-0" id="ragLangkahPopup">' + langkah.innerHTML + '</ol>',
                    allowOutsideClick: false, showConfirmButton: false,
                    didOpen: () => {
                        const l = $('#ragLangkahPopup');
                        $('[data-langkah="unggah"]', l).remove();
                        l.querySelectorAll('li').forEach(li => { li.className = ''; $('.rag-langkah__info', li).textContent = ''; });
                    },
                });
                wadahLangkah = $('#ragLangkahPopup'); // penanda langkah tampil di popup
                sedangProses = true;
                try {
                    // Proses ulang = ekstrak ulang (kecuali tinggal embedding yang belum)
                    const hasil = await proses(btn.dataset.id, btn.dataset.lewatiChunk === '1');
                    sedangProses = false;
                    await swal({ icon: 'success', title: 'Berhasil diproses', text: hasil.pesan });
                } catch (err) {
                    sedangProses = false;
                    await swal({ icon: 'error', title: 'Proses gagal', text: err.message });
                } finally {
                    wadahLangkah = langkah;
                    location.reload();
                }
            }));

            // ---------------- Lihat isi chunk ----------------
            const modal = new bootstrap.Modal('#modalChunk');
            document.querySelectorAll('.btn-lihat').forEach(btn => btn.addEventListener('click', async () => {
                $('#chunkJudul').textContent = 'Memuat...';
                $('#chunkIsi').innerHTML = '<div class="text-center py-4"><span class="spinner-border text-primary"></span></div>';
                modal.show();
                try {
                    const res = await fetch(btn.dataset.url, { headers: { 'Accept': 'application/json' } });
                    const data = await res.json();
                    $('#chunkJudul').textContent = data.judul + ' · ' + data.chunks.length + ' chunk';
                    $('#chunkIsi').innerHTML = data.chunks.map(c => `
                        <div class="rag-chunk">
                            <div class="rag-chunk__kepala">
                                <span class="badge rag-kategori">#${c.no}</span>
                                <small class="text-muted">${c.karakter.toLocaleString('id-ID')} karakter</small>
                                ${c.embedding ? `<small class="text-success ms-auto"><i class="mdi mdi-check-circle"></i> embedding ${c.embedding} dimensi</small>`
                                    : '<small class="text-warning ms-auto"><i class="mdi mdi-alert"></i> belum embedding</small>'}
                            </div>
                            <div class="rag-chunk__isi">${esc(c.isi)}</div>
                        </div>`).join('') || '<p class="text-muted text-center">Belum ada chunk.</p>';
                } catch (e) {
                    $('#chunkIsi').innerHTML = '<p class="text-danger text-center">Gagal memuat isi dokumen.</p>';
                }
            }));

            // ---------------- Uji pencarian ----------------
            $('#formUji').addEventListener('submit', async (e) => {
                e.preventDefault();
                const q = $('#ujiQuery').value.trim();
                if (!q) return $('#ujiQuery').focus();
                const btn = $('#ujiKirim'), wadah = $('#ujiHasil');
                btn.disabled = true;
                wadah.innerHTML = '<div class="rag-uji__kosong"><span class="spinner-border text-primary"></span><span>Mencari potongan yang relevan...</span></div>';
                try {
                    const data = await postJson(URL.uji, { query: q });
                    wadah.innerHTML = data.hasil.length ? data.hasil.map((h, i) => {
                        const warna = h.skor >= 60 ? 'tinggi' : h.skor >= 40 ? 'sedang' : 'rendah';
                        return `<div class="rag-hasil">
                            <div class="rag-hasil__kepala">
                                <strong>${i + 1}. ${esc(h.judul)}</strong>
                                <span class="rag-skor rag-skor--${warna}">${h.skor.toLocaleString('id-ID')}%</span>
                            </div>
                            <div class="rag-skor__bar"><span class="rag-skor--${warna}" style="width:${Math.max(4, h.skor)}%"></span></div>
                            <p class="mb-0 small">${esc(h.isi)}</p>
                        </div>`;
                    }).join('') : '<div class="rag-uji__kosong"><i class="mdi mdi-file-hidden"></i><span>Belum ada dokumen yang ter-embedding.</span></div>';
                } catch (err) {
                    wadah.innerHTML = `<div class="rag-uji__kosong text-danger"><i class="mdi mdi-alert-circle-outline"></i><span>${esc(err.message)}</span></div>`;
                } finally {
                    btn.disabled = false;
                }
            });
        })();
    </script>
@endsection
