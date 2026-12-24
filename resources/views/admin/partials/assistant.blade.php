{{-- ============================================================
     AI Assistant IMS — tombol chat melayang + panel percakapan
     Backend: POST route('assistant.chat') -> AssistantController
     ============================================================ --}}
@php
    $asistenUser = auth()->user();
    $asistenRole = \App\Support\Rute::role();
    // Dokumen RAG terbaru yang sudah siap -> jadi contoh pertanyaan SOP
    $asistenDokumen = rescue(fn () => \App\Models\RagDocument::whereHas('chunks', fn ($q) => $q->whereNotNull('embedding'))
        ->latest()->value('title'), null, false);
    $asistenSaran = array_values(array_filter([
        $asistenDokumen ? 'Jelaskan langkah-langkah ' . $asistenDokumen : null,
        'Ringkasan kondisi gudang hari ini',
        'Material apa saja yang stoknya menipis?',
        'Apa tugas saya yang sedang menunggu?',
        $asistenRole === 'STAFF' ? 'Bagaimana status bon permintaan saya?' : null,
        $asistenRole === 'STAFF' ? 'Cara membuat Bon Permintaan' : null,
        $asistenRole === 'ADMIN' ? 'Bon mana yang siap dibuat Barang Keluar?' : null,
        in_array($asistenRole, ['ADMIN', 'SUPERVISORPPIC', 'MANAGER']) ? 'Material paling banyak keluar 30 hari terakhir' : null,
        $asistenRole === 'MANAGER' ? 'Stock opname yang menunggu approval' : null,
    ]));
@endphp

<div id="asisten" class="asisten"
    data-url="{{ route('assistant.chat') }}"
    data-token="{{ csrf_token() }}"
    data-user="{{ $asistenUser->id }}"
    data-nama="{{ \Illuminate\Support\Str::before($asistenUser->name, ' ') }}"
    data-aktif="{{ \App\Services\Assistant\AssistantService::aktif() ? '1' : '0' }}"
    data-saran='@json($asistenSaran)'>

    {{-- Tombol melayang --}}
    <button type="button" class="asisten__fab" id="asistenFab" aria-label="Buka Asisten IMS" aria-expanded="false" aria-controls="asistenPanel">
        <span class="asisten__fab-ikon asisten__fab-ikon--buka"><i class="mdi mdi-robot-happy-outline"></i></span>
        <span class="asisten__fab-ikon asisten__fab-ikon--tutup"><i class="mdi mdi-close"></i></span>
        <span class="asisten__fab-label">Tanya IMSAgent </span>
    </button>

    {{-- Panel chat --}}
    <section class="asisten__panel" id="asistenPanel" role="dialog" aria-label="Asisten IMS" aria-hidden="true">
        <header class="asisten__header">
            <div class="asisten__avatar"><i class="mdi mdi-robot-happy-outline"></i></div>
            <div class="asisten__judul">
                <strong>Asisten IMS</strong>
                <span class="asisten__status"><i></i> {{ \App\Services\Assistant\AssistantService::aktif() ? 'Online · siap membantu' : 'Belum dikonfigurasi' }}</span>
            </div>
            <button type="button" class="asisten__ikon-btn" id="asistenBaru" title="Percakapan baru"><i class="mdi mdi-refresh"></i></button>
            <button type="button" class="asisten__ikon-btn" id="asistenTutup" title="Tutup"><i class="mdi mdi-chevron-down"></i></button>
        </header>

        <div class="asisten__isi" id="asistenIsi" aria-live="polite"></div>

        <form class="asisten__form" id="asistenForm" autocomplete="off">
            <textarea id="asistenInput" rows="1" maxlength="1000" placeholder="Tanya stok, status bon, cara pakai menu..." aria-label="Ketik pesan"></textarea>
            <button type="submit" class="asisten__kirim" id="asistenKirim" title="Kirim (Enter)"><i class="mdi mdi-send"></i></button>
        </form>
        <div class="asisten__catatan">Asisten AI bisa keliru. Data diambil dari sistem sesuai hak akses Anda.</div>
    </section>
</div>

<script>
(function () {
    const root = document.getElementById('asisten');
    if (!root) return;

    const el = (id) => document.getElementById(id);
    const fab = el('asistenFab'), panel = el('asistenPanel'), isi = el('asistenIsi');
    const form = el('asistenForm'), input = el('asistenInput'), kirimBtn = el('asistenKirim');
    const KUNCI = 'asisten:' + root.dataset.user;
    // id percakapan di database (rag_conversations); kosong = percakapan baru
    const K_PERCAKAPAN = KUNCI + ':percakapan';
    const bacaPercakapan = () => { try { return Number(sessionStorage.getItem(K_PERCAKAPAN)) || null; } catch (e) { return null; } };
    const simpanPercakapan = (id) => { try { id ? sessionStorage.setItem(K_PERCAKAPAN, String(id)) : sessionStorage.removeItem(K_PERCAKAPAN); } catch (e) {} };
    const aktif = root.dataset.aktif === '1';
    const saran = JSON.parse(root.dataset.saran || '[]');
    let riwayat = [];
    let sibuk = false;

    try { riwayat = JSON.parse(sessionStorage.getItem(KUNCI)) || []; } catch (e) { riwayat = []; }
    const simpan = () => { try { sessionStorage.setItem(KUNCI, JSON.stringify(riwayat.slice(-30))); } catch (e) {} };

    // ---------- Markdown ringan (aman: escape dulu baru format) ----------
    const esc = (s) => s.replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

    function inline(s) {
        return s
            .replace(/`([^`]+)`/g, '<code>$1</code>')
            .replace(/\*\*([^*]+)\*\*/g, '<strong>$1</strong>')
            .replace(/(^|[^*])\*([^*\s][^*]*)\*/g, '$1<em>$2</em>')
            .replace(/(^|[\s(])_([^_\s][^_]*?)_(?=[\s.,;:!?)]|$)/g, '$1<em>$2</em>')
            .replace(/\[([^\]]+)\]\(((?:https?:\/\/|\/)[^\s)]+)\)/g, (m, t, u) => {
                const luar = /^https?:/.test(u) && !u.startsWith(location.origin);
                return `<a href="${u}"${luar ? ' target="_blank" rel="noopener"' : ''}>${t}</a>`;
            });
    }

    function markdown(teks) {
        const baris = esc(teks).split('\n');
        let html = '', list = null, tabel = [];

        const tutupList = () => { if (list) { html += `</${list}>`; list = null; } };
        const tutupTabel = () => {
            if (!tabel.length) return;
            const rows = tabel.filter((r) => !/^\s*\|?\s*:?-{2,}/.test(r));
            html += '<div class="asisten__tabel"><table>' + rows.map((r, i) => {
                const sel = r.replace(/^\s*\||\|\s*$/g, '').split('|').map((c) => inline(c.trim()));
                const tag = i === 0 ? 'th' : 'td';
                return '<tr>' + sel.map((c) => `<${tag}>${c}</${tag}>`).join('') + '</tr>';
            }).join('') + '</table></div>';
            tabel = [];
        };

        for (const b of baris) {
            if (/^\s*\|.*\|\s*$/.test(b)) { tutupList(); tabel.push(b); continue; }
            tutupTabel();
            let m;
            if ((m = b.match(/^\s*[-*•]\s+(.*)/))) {
                if (list !== 'ul') { tutupList(); html += '<ul>'; list = 'ul'; }
                html += `<li>${inline(m[1])}</li>`;
            } else if ((m = b.match(/^\s*\d+[.)]\s+(.*)/))) {
                if (list !== 'ol') { tutupList(); html += '<ol>'; list = 'ol'; }
                html += `<li>${inline(m[1])}</li>`;
            } else if ((m = b.match(/^\s*#{1,4}\s+(.*)/))) {
                tutupList(); html += `<p class="asisten__h">${inline(m[1])}</p>`;
            } else if (b.trim() === '') {
                tutupList();
            } else {
                tutupList(); html += `<p>${inline(b)}</p>`;
            }
        }
        tutupList(); tutupTabel();
        return html;
    }

    // ---------- Render ----------
    function bubble(role, teks, opsi = {}) {
        const w = document.createElement('div');
        w.className = 'asisten__pesan asisten__pesan--' + (role === 'user' ? 'user' : 'bot') + (opsi.error ? ' asisten__pesan--error' : '');
        const b = document.createElement('div');
        b.className = 'asisten__bubble';
        if (role === 'user') b.textContent = teks; else b.innerHTML = markdown(teks);
        w.appendChild(b);
        // Judul dokumen knowledge base yang dipakai sebagai sumber jawaban
        if (opsi.sumber && opsi.sumber.length) {
            const s = document.createElement('div');
            s.className = 'asisten__sumber';
            const label = document.createElement('span');
            label.innerHTML = '<i class="mdi mdi-book-open-page-variant-outline"></i> Sumber:';
            s.appendChild(label);
            opsi.sumber.forEach((judul) => {
                const chip = document.createElement('span');
                chip.className = 'asisten__sumber-chip';
                chip.textContent = judul;
                s.appendChild(chip);
            });
            b.appendChild(s); // di dalam bubble, di bawah jawaban
        }
        isi.appendChild(w);
        isi.scrollTop = isi.scrollHeight;
        return w;
    }

    function sambutan() {
        isi.innerHTML = '';
        const nama = root.dataset.nama || '';
        bubble('assistant', aktif
            ? `Halo **${nama}**! 👋 Saya **Asisten IMS**.\nSaya bisa bantu cek stok material, status bon & barang keluar, tugas approval Anda, cara pakai menu, sampai menjelaskan **SOP & instruksi kerja** perusahaan.`
            : 'Asisten IMS **belum dikonfigurasi**.\nAdmin perlu mengisi `SUMOPOD_API_KEY` di file `.env` lalu menjalankan `php artisan config:clear`.', { error: !aktif });

        if (aktif && saran.length) {
            const wrap = document.createElement('div');
            wrap.className = 'asisten__saran';
            saran.forEach((s) => {
                const c = document.createElement('button');
                c.type = 'button';
                c.textContent = s;
                c.addEventListener('click', () => kirim(s));
                wrap.appendChild(c);
            });
            isi.appendChild(wrap);
        }
    }

    function renderSemua() {
        sambutan();
        riwayat.forEach((m) => bubble(m.role, m.content, { sumber: m.sumber }));
    }

    function mengetik() {
        const w = document.createElement('div');
        w.className = 'asisten__pesan asisten__pesan--bot asisten__mengetik';
        w.innerHTML = '<div class="asisten__bubble"><span></span><span></span><span></span></div>';
        isi.appendChild(w);
        isi.scrollTop = isi.scrollHeight;
        return w;
    }

    // ---------- Kirim ----------
    async function kirim(teks) {
        teks = (teks || '').trim();
        if (!teks || sibuk || !aktif) return;
        sibuk = true;
        kirimBtn.disabled = true;
        input.value = '';
        autoTinggi();

        isi.querySelector('.asisten__saran')?.remove();
        bubble('user', teks);
        const loader = mengetik();
        const konteks = riwayat.slice(-10).map((m) => ({ role: m.role, content: m.content })); // tanpa field sumber

        try {
            const res = await fetch(root.dataset.url, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': root.dataset.token, 'X-Requested-With': 'XMLHttpRequest' },
                body: JSON.stringify({ pesan: teks, riwayat: konteks, conversation_id: bacaPercakapan() }),
            });
            const data = await res.json().catch(() => ({}));
            loader.remove();

            if (res.ok && data.ok) {
                if (data.conversation_id) simpanPercakapan(data.conversation_id);
                bubble('assistant', data.balasan, { sumber: data.sumber });
                riwayat.push({ role: 'user', content: teks }, { role: 'assistant', content: data.balasan, sumber: data.sumber || [] });
                simpan();
            } else {
                // Sesi sudah diakhiri server (auto-logout) -> ke halaman login dengan popup
                if ((data.sesi_habis || res.status === 401) && window.sesiBerakhir) {
                    window.sesiBerakhir();
                    return;
                }
                const pesan = data.pesan
                    || (res.status === 429 ? 'Terlalu banyak pertanyaan. Tunggu sebentar lalu coba lagi.' : null)
                    || (res.status === 419 ? 'Sesi login habis. Muat ulang halaman.' : null)
                    || (data.errors ? Object.values(data.errors).flat()[0] : null)
                    || 'Asisten sedang tidak bisa dihubungi. Coba lagi.';
                bubble('assistant', '⚠️ ' + pesan, { error: true });
            }
        } catch (e) {
            loader.remove();
            bubble('assistant', '⚠️ Koneksi terputus. Periksa jaringan Anda lalu coba lagi.', { error: true });
        } finally {
            sibuk = false;
            kirimBtn.disabled = false;
            input.focus();
        }
    }

    // ---------- Buka / tutup ----------
    function buka(status) {
        root.classList.toggle('asisten--buka', status);
        fab.setAttribute('aria-expanded', status);
        panel.setAttribute('aria-hidden', !status);
        try { sessionStorage.setItem(KUNCI + ':buka', status ? '1' : '0'); } catch (e) {}
        if (status) { isi.scrollTop = isi.scrollHeight; setTimeout(() => input.focus(), 200); }
    }

    function autoTinggi() {
        input.style.height = 'auto';
        input.style.height = Math.min(input.scrollHeight, 120) + 'px';
    }

    fab.addEventListener('click', () => buka(!root.classList.contains('asisten--buka')));
    el('asistenTutup').addEventListener('click', () => buka(false));
    el('asistenBaru').addEventListener('click', async () => {
        if (riwayat.length && window.konfirmasi && !(await window.konfirmasi({ tipe: 'reset', judul: 'Mulai percakapan baru?', pesan: 'Riwayat chat dengan asisten akan dihapus.', tombol: 'Ya, mulai baru' }))) return;
        riwayat = []; simpan(); simpanPercakapan(null); sambutan(); input.focus();
    });
    form.addEventListener('submit', (e) => { e.preventDefault(); kirim(input.value); });
    input.addEventListener('input', autoTinggi);
    input.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' && !e.shiftKey && !e.isComposing) { e.preventDefault(); kirim(input.value); }
    });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && root.classList.contains('asisten--buka')) buka(false); });

    if (!aktif) { input.disabled = true; kirimBtn.disabled = true; input.placeholder = 'Asisten belum dikonfigurasi'; }

    renderSemua();
    try { if (sessionStorage.getItem(KUNCI + ':buka') === '1') buka(true); } catch (e) {}

    window.AsistenIMS = { buka: () => buka(true), tanya: (t) => { buka(true); kirim(t); } };
})();
</script>
