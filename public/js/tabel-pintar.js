/*
 * Tabel Pintar — pencarian kata kunci + paging di sisi browser.
 *
 * Pakai: <table data-tabel> ... </table>
 *   data-per-halaman="8"            jumlah baris per halaman (default 8)
 *   data-placeholder="Cari ..."     placeholder kotak cari (opsional)
 *
 * Di baris <tbody>:
 *   data-tabel-tetap   baris selalu tampil (mis. "Saldo Awal"), tidak dihitung/dicari
 *   baris "data kosong" (1 sel dengan colspan) otomatis diabaikan
 *
 * Kata kunci & halaman terakhir diingat per halaman (sessionStorage),
 * jadi setelah approve/hapus/simpan user kembali ke posisi yang sama.
 */
(function () {
    'use strict';

    const LEWATI = 'template, script, style, .modal, select, .dropdown-menu';

    function teksBersih(el) {
        let hasil = '';
        el.childNodes.forEach((n) => {
            if (n.nodeType === Node.TEXT_NODE) {
                hasil += ' ' + n.textContent;
            } else if (n.nodeType === Node.ELEMENT_NODE && !n.matches(LEWATI)) {
                if (n.matches('input:not([type=hidden])')) hasil += ' ' + (n.value || '');
                else hasil += teksBersih(n);
            }
        });
        return hasil;
    }

    const normal = (s) => (s || '').toLowerCase().replace(/\s+/g, ' ').trim();

    function simpanState(kunci, state) {
        try { sessionStorage.setItem(kunci, JSON.stringify(state)); } catch (e) { /* abaikan */ }
    }

    function bacaState(kunci) {
        try { return JSON.parse(sessionStorage.getItem(kunci)) || {}; } catch (e) { return {}; }
    }

    function buatEl(tag, kelas, html) {
        const el = document.createElement(tag);
        if (kelas) el.className = kelas;
        if (html !== undefined) el.innerHTML = html;
        return el;
    }

    // Nomor halaman dengan elipsis: 1 … 4 5 6 … 12
    function daftarHalaman(aktif, total) {
        if (total <= 7) return Array.from({ length: total }, (_, i) => i + 1);
        const set = new Set([1, total, aktif - 1, aktif, aktif + 1]);
        if (aktif <= 3) [2, 3, 4].forEach((n) => set.add(n));
        if (aktif >= total - 2) [total - 1, total - 2, total - 3].forEach((n) => set.add(n));
        const urut = [...set].filter((n) => n >= 1 && n <= total).sort((a, b) => a - b);
        const hasil = [];
        urut.forEach((n, i) => {
            if (i && n - urut[i - 1] > 1) hasil.push('…');
            hasil.push(n);
        });
        return hasil;
    }

    function pasang(table, indeks) {
        const tbody = table.tBodies[0];
        if (!tbody || table.dataset.tabelSiap) return;
        table.dataset.tabelSiap = '1';

        const perHalaman = parseInt(table.dataset.perHalaman, 10) || 8;
        const kunci = 'tabel:' + location.pathname + ':' + indeks;
        const jumlahKolom = Math.max(1, ...[...table.querySelectorAll('thead tr')].map(
            (tr) => [...tr.cells].reduce((t, c) => t + (c.colSpan || 1), 0)
        ));

        const semua = [...tbody.rows];
        const baris = semua
            .filter((tr) => !tr.hasAttribute('data-tabel-tetap'))
            .filter((tr) => !(tr.cells.length === 1 && tr.cells[0].colSpan > 1));
        // baris "kosong" bawaan server tetap dibiarkan (hanya muncul saat data memang kosong)

        const indeksCari = new Map(baris.map((tr) => [tr, normal(teksBersih(tr) + ' ' + (tr.dataset.cari || ''))]));

        // ---------- UI ----------
        const wrapper = table.closest('.table-responsive') || table;

        const bar = buatEl('div', 'tabel-pintar__bar');
        const cari = buatEl('div', 'tabel-pintar__cari');
        cari.innerHTML = '<i class="mdi mdi-magnify"></i>';
        const input = buatEl('input', 'form-control');
        input.type = 'search';
        input.placeholder = table.dataset.placeholder || 'Cari kata kunci...';
        input.setAttribute('aria-label', 'Cari di tabel');
        const hapus = buatEl('button', 'tabel-pintar__hapus', '<i class="mdi mdi-close"></i>');
        hapus.type = 'button';
        hapus.title = 'Hapus pencarian';
        cari.append(input, hapus);
        const info = buatEl('div', 'tabel-pintar__info');
        bar.append(cari, info);

        const bawah = buatEl('div', 'tabel-pintar__bawah');
        const infoBawah = buatEl('div', 'tabel-pintar__info');
        const nav = buatEl('ul', 'pagination pagination-sm mb-0 tabel-pintar__pager');
        bawah.append(infoBawah, nav);

        wrapper.parentNode.insertBefore(bar, wrapper);
        wrapper.parentNode.insertBefore(bawah, wrapper.nextSibling);

        const barisTidakAda = buatEl('tr', 'tabel-pintar__nihil');
        const tdNihil = buatEl('td');
        tdNihil.colSpan = jumlahKolom;
        barisTidakAda.appendChild(tdNihil);

        // ---------- State ----------
        const awal = bacaState(kunci);
        let kataKunci = awal.q || '';
        let halaman = awal.hal || 1;
        input.value = kataKunci;

        function render() {
            const kata = normal(kataKunci).split(' ').filter(Boolean);
            const cocok = baris.filter((tr) => {
                const t = indeksCari.get(tr);
                return kata.every((k) => t.includes(k));
            });

            const totalHal = Math.max(1, Math.ceil(cocok.length / perHalaman));
            halaman = Math.min(Math.max(1, halaman), totalHal);
            const mulai = (halaman - 1) * perHalaman;
            const tampil = new Set(cocok.slice(mulai, mulai + perHalaman));

            baris.forEach((tr) => { tr.style.display = tampil.has(tr) ? '' : 'none'; });

            if (baris.length && !cocok.length) {
                tdNihil.textContent = 'Tidak ada data yang cocok dengan "' + kataKunci.trim() + '".';
                tbody.appendChild(barisTidakAda);
            } else {
                barisTidakAda.remove();
            }

            const teksInfo = cocok.length
                ? 'Menampilkan ' + (mulai + 1) + '–' + (mulai + tampil.size) + ' dari ' + cocok.length + ' data'
                    + (kata.length ? ' (difilter dari ' + baris.length + ')' : '')
                : (baris.length ? 'Tidak ada hasil' : 'Belum ada data');
            info.textContent = teksInfo;
            infoBawah.textContent = teksInfo;
            hapus.style.visibility = kataKunci ? 'visible' : 'hidden';

            // pager
            nav.innerHTML = '';
            const item = (label, hal, opsi = {}) => {
                const li = buatEl('li', 'page-item' + (opsi.aktif ? ' active' : '') + (opsi.mati ? ' disabled' : ''));
                const a = buatEl(opsi.mati || opsi.aktif ? 'span' : 'a', 'page-link', label);
                if (!opsi.mati && !opsi.aktif) {
                    a.href = '#';
                    a.addEventListener('click', (e) => { e.preventDefault(); halaman = hal; simpan(); render(); });
                }
                li.appendChild(a);
                nav.appendChild(li);
            };
            item('<i class="mdi mdi-chevron-left"></i>', halaman - 1, { mati: halaman === 1 });
            daftarHalaman(halaman, totalHal).forEach((n) => {
                if (n === '…') item('…', 0, { mati: true });
                else item(String(n), n, { aktif: n === halaman });
            });
            item('<i class="mdi mdi-chevron-right"></i>', halaman + 1, { mati: halaman === totalHal });
            bawah.style.display = cocok.length > perHalaman ? '' : 'none';
        }

        function simpan() { simpanState(kunci, { q: kataKunci, hal: halaman }); }

        let tunda;
        input.addEventListener('input', () => {
            clearTimeout(tunda);
            tunda = setTimeout(() => { kataKunci = input.value; halaman = 1; simpan(); render(); }, 150);
        });
        input.addEventListener('keydown', (e) => {
            if (e.key === 'Enter') e.preventDefault(); // jangan submit form di sekitarnya
            if (e.key === 'Escape') { input.value = ''; input.dispatchEvent(new Event('input')); }
        });
        hapus.addEventListener('click', () => { input.value = ''; kataKunci = ''; halaman = 1; simpan(); render(); input.focus(); });

        render();
    }

    function init() {
        document.querySelectorAll('table[data-tabel]').forEach(pasang);
    }

    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
    else init();

    window.TabelPintar = { init };
})();
