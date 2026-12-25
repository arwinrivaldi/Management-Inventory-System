{{--
    Loader halaman dengan logo Waskita Precast.
    - Tampil saat halaman pertama dimuat, lalu memudar.
    - Tampil lagi saat pindah halaman (klik link) atau submit form.
    - Tidak tampil untuk: target="_blank", link unduh/cetak/export, link #, atau elemen
      dengan atribut data-tanpa-loader.
    - Bisa dipanggil manual: loaderWaskita.tampil('Menyimpan'), loaderWaskita.sembunyi().
--}}
<div class="wsk-loader is-aktif" id="wskLoader" role="status" aria-live="polite" aria-label="Memuat halaman">
    <div class="wsk-loader__emblem">
        <img class="wsk-loader__w" src="{{ asset('images/waskita-emblem.png') }}" alt="" aria-hidden="true">
        <span class="wsk-loader__kilau" aria-hidden="true"></span>
        <svg class="wsk-loader__orbit" viewBox="0 0 200 150" aria-hidden="true">
            <g transform="rotate(-18 100 78)">
                <ellipse class="jejak" cx="100" cy="78" rx="94" ry="40" pathLength="400" />
                <ellipse class="komet" cx="100" cy="78" rx="94" ry="40" pathLength="400" />
                <ellipse class="komet komet--navy" cx="100" cy="78" rx="94" ry="40" pathLength="400" />
            </g>
        </svg>
    </div>
    <div class="wsk-loader__teks" aria-hidden="true"></div>
    <div class="wsk-loader__bar" aria-hidden="true"></div>
    <p class="wsk-loader__pesan" id="wskLoaderPesan">Memuat</p>
</div>

<script>
    (function () {
        const el = document.getElementById('wskLoader');
        const pesanEl = document.getElementById('wskLoaderPesan');
        if (!el) return;

        // Link/form yang biasanya mengunduh file atau membuka tab cetak: jangan tampilkan loader.
        const POLA_UNDUH = /(unduh|download|export|excel|pdf|cetak|print|qr)(\b|[\/?._-])/i;
        let pengaman = null;

        function tampil(pesan) {
            pesanEl.textContent = pesan || 'Memuat';
            el.classList.add('is-aktif');
            // Pengaman: kalau ternyata halaman tidak berpindah (mis. file terunduh), tutup sendiri.
            clearTimeout(pengaman);
            pengaman = setTimeout(sembunyi, 15000);
        }

        function sembunyi() {
            clearTimeout(pengaman);
            el.classList.remove('is-aktif');
        }

        window.loaderWaskita = { tampil, sembunyi };

        // Halaman selesai dimuat → sembunyikan.
        if (document.readyState === 'complete') sembunyi();
        else window.addEventListener('load', sembunyi);

        // Kembali via tombol Back (bfcache) → jangan tertinggal loader.
        window.addEventListener('pageshow', (e) => { if (e.persisted) sembunyi(); });

        // ---- Klik link ----
        document.addEventListener('click', function (e) {
            const a = e.target.closest('a[href]');
            if (!a || e.button !== 0 || e.ctrlKey || e.metaKey || e.shiftKey || e.altKey) return;
            if (a.target && a.target !== '_self') return;
            if (a.hasAttribute('download') || a.closest('[data-tanpa-loader]')) return;
            if (a.dataset.bsToggle || a.getAttribute('role') === 'button') return;

            const href = a.getAttribute('href').trim();
            if (!href || href.startsWith('#') || /^(javascript|mailto|tel):/i.test(href)) return;

            const url = new URL(a.href, location.href);
            if (url.origin !== location.origin) return;
            if (url.pathname === location.pathname && url.search === location.search && url.hash) return;
            if (POLA_UNDUH.test(url.pathname + url.search)) return;

            // Tunggu handler lain selesai; kalau ada yang membatalkan (preventDefault), loader tidak muncul.
            setTimeout(() => { if (!e.defaultPrevented) tampil(); }, 0);
        });

        // ---- Submit form ----
        function bolehUntukForm(form, submitter) {
            if (!form || form.closest('[data-tanpa-loader]')) return false;
            const target = (submitter && submitter.getAttribute('formtarget')) || form.target;
            if (target && target !== '_self') return false;
            if ((form.method || '').toLowerCase() === 'dialog') return false;
            const aksi = (submitter && submitter.getAttribute('formaction')) || form.getAttribute('action') || '';
            return !POLA_UNDUH.test(aksi);
        }

        document.addEventListener('submit', function (e) {
            const form = e.target;
            if (!bolehUntukForm(form, e.submitter)) return;
            const pesan = (form.method || '').toLowerCase() === 'get' ? 'Memuat' : 'Memproses';
            setTimeout(() => { if (!e.defaultPrevented) tampil(pesan); }, 0);
        });

        // form.submit() lewat JS (mis. setelah popup konfirmasi) tidak memicu event submit.
        const submitAsli = HTMLFormElement.prototype.submit;
        HTMLFormElement.prototype.submit = function () {
            if (bolehUntukForm(this)) tampil('Memproses');
            return submitAsli.apply(this, arguments);
        };
    })();
</script>
